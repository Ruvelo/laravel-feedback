<?php

declare(strict_types=1);

namespace Ruvelo\Feedback\Tests\Feature;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Ruvelo\Feedback\Events\EntryDrafted;
use Ruvelo\Feedback\Feedback;
use Ruvelo\Feedback\Models\Entry;
use Ruvelo\Feedback\Notifications\RequestStatusChanged;
use Ruvelo\Feedback\Tests\TestCase;
use Ruvelo\Inbox\Inbox;
use Ruvelo\Inbox\InboxMessage;

class ShippingTest extends TestCase
{
    public function test_shipping_drafts_nothing_by_default(): void
    {
        Event::fake([EntryDrafted::class]);
        $this->assertFalse(config('feedback.shipping.draft_changelog'));
        $this->managers('Maya Okafor');
        $maya = $this->user('Maya Okafor');
        $request = Feedback::post($this->user(), 'Dark mode');

        $this->actingAs($maya)->get($request->url())->assertDontSee('Shipping it drafts a changelog entry');

        Feedback::ship($request);

        $this->assertSame(0, Entry::query()->count());
        $this->assertNull($request->refresh()->entry_id);
        $this->assertSame('shipped', $request->status);
        Event::assertNotDispatched(EntryDrafted::class);
    }

    public function test_shipping_drafts_a_linked_changelog_entry(): void
    {
        config(['feedback.shipping.draft_changelog' => true]);
        Event::fake([EntryDrafted::class]);
        $ada = $this->user();
        $request = Feedback::post($ada, 'CSV [export]', 'Let me export **invoices** to CSV.');
        Feedback::vote($request, $this->user('Tom Reyes'));

        Feedback::ship($request->refresh());

        $entry = Entry::query()->sole();
        $this->assertSame('CSV [export]', $entry->title);
        $this->assertFalse($entry->isPublished());
        $this->assertSame(['new'], $entry->labels);
        $this->assertStringContainsString('> Let me export invoices to CSV.', $entry->body);
        $this->assertStringContainsString('[CSV \\[export\\]]('.$request->url().') (2 votes)', $entry->body);
        $this->assertSame($entry->id, $request->refresh()->entry_id);
        $this->assertSame('shipped', $request->status);
        Event::assertDispatched(EntryDrafted::class, fn (EntryDrafted $event) => $event->entry->is($entry) && $event->request->is($request));

        // The draft isn't public until it's published.
        $this->get('/feedback/changelog')->assertDontSee('CSV [export]');
    }

    public function test_an_entry_given_or_already_linked_is_used_instead(): void
    {
        $entry = Feedback::saveEntry(new Entry, ['title' => 'December release', 'body' => '…']);
        $first = Feedback::post($this->user(), 'Dark mode');
        $second = Feedback::post($this->user('Tom Reyes'), 'Bulk edit');

        Feedback::ship($first, $entry);
        Feedback::saveEntry($entry, [], [$first, $second]);
        Feedback::ship($second->refresh());

        $this->assertSame(1, Entry::query()->count());
        $this->assertSame([$entry->id, $entry->id], [$first->refresh()->entry_id, $second->refresh()->entry_id]);
    }

    public function test_drafting_can_be_turned_off_and_needs_the_changelog(): void
    {
        config(['feedback.shipping.draft_changelog' => false]);
        Feedback::ship(Feedback::post($this->user(), 'Dark mode'));
        $this->assertSame(0, Entry::query()->count());

        config(['feedback.shipping.draft_changelog' => true, 'feedback.sections.changelog' => false]);
        Feedback::ship(Feedback::post($this->user('Tom Reyes'), 'Bulk edit'));
        $this->assertSame(0, Entry::query()->count());
    }

    public function test_an_unknown_label_is_left_off(): void
    {
        config(['feedback.shipping.draft_changelog' => true, 'feedback.shipping.label' => 'nope']);
        Feedback::ship(Feedback::post($this->user(), 'Dark mode'));

        $this->assertSame([], Entry::query()->sole()->labels);
    }

    public function test_by_default_voters_hear_right_away_and_only_once(): void
    {
        config(['feedback.shipping.draft_changelog' => true]);
        $ada = $this->user();
        $tom = $this->user('Tom Reyes');
        $request = Feedback::post($ada, 'Dark mode');
        Feedback::vote($request, $tom);

        Feedback::ship($request->refresh());

        $data = $tom->notifications()->sole()->data;
        $this->assertSame('Shipped: Dark mode', $data['title']);
        $this->assertSame($request->url(), $data['url']);
        $this->assertSame('🚀', $data['icon']);
        $this->assertNull($data['entry_id']);

        Feedback::saveEntry(Entry::query()->sole(), ['published_at' => now()]);
        $this->assertSame(1, $tom->notifications()->count());
    }

    public function test_voters_can_hear_when_the_entry_is_published_instead(): void
    {
        config(['feedback.shipping.notify' => 'published', 'feedback.shipping.draft_changelog' => true]);
        $ada = $this->user();
        $tom = $this->user('Tom Reyes');
        $request = Feedback::post($ada, 'Dark mode');
        Feedback::vote($request, $tom);

        Feedback::ship($request->refresh());
        $this->assertSame(0, $tom->notifications()->count());
        $this->assertSame('shipped', $request->refresh()->status);

        $entry = Feedback::saveEntry(Entry::query()->sole(), ['body' => 'Dark mode is here.', 'published_at' => now()]);

        $data = $tom->notifications()->sole()->data;
        $this->assertSame('Shipped: Dark mode', $data['title']);
        $this->assertSame($entry->url(), $data['url']);
        $this->assertSame($entry->id, $data['entry_id']);
        $this->assertSame(1, $ada->notifications()->count());

        // Saving it again tells nobody twice.
        Feedback::saveEntry($entry, ['body' => 'Dark mode is here, everywhere.']);
        $this->assertSame(1, $tom->notifications()->count());
    }

    public function test_waiting_for_publication_still_announces_requests_shipped_without_an_entry(): void
    {
        config(['feedback.shipping.notify' => 'published', 'feedback.shipping.draft_changelog' => false]);
        $ada = $this->user();
        $request = Feedback::post($this->user('Tom Reyes'), 'Dark mode');
        Feedback::vote($request, $ada);

        Feedback::ship($request->refresh());

        $this->assertSame(1, $ada->notifications()->count());
    }

    public function test_the_manage_screen_drafts_and_says_so(): void
    {
        config(['feedback.shipping.draft_changelog' => true]);
        Notification::fake();
        $this->managers('Maya Okafor');
        $maya = $this->user('Maya Okafor');
        $request = Feedback::post($this->user(), 'Dark mode');

        $this->actingAs($maya)->get($request->url())->assertSee('Shipping it drafts a changelog entry');

        $this->actingAs($maya)->post('/feedback/manage/requests/'.$request->id.'/status', ['status' => 'shipped', 'notify' => '1'])
            ->assertSessionHas('feedback.status', 'Status changed to Shipped. Voters will hear about it. A changelog entry was drafted for it: edit and publish it under Changelog.');

        $this->assertNotNull($request->refresh()->entry_id);
        $this->actingAs($maya)->get('/feedback/manage/changelog')->assertSee('Dark mode');

        config(['feedback.shipping.notify' => 'published']);
        $other = Feedback::post($this->user('Tom Reyes'), 'Bulk edit');
        $this->actingAs($maya)->post('/feedback/manage/requests/'.$other->id.'/status', ['status' => 'shipped', 'notify' => '1'])
            ->assertSessionHas('feedback.status', 'Status changed to Shipped. Voters will hear about it when its changelog entry is published. A changelog entry was drafted for it: edit and publish it under Changelog.');
    }

    public function test_the_stored_notification_is_what_the_inbox_reads(): void
    {
        $ada = $this->user();
        $request = Feedback::post($ada, 'Dark mode');
        $entry = Feedback::publish('Dark mode is here', 'Finally.', ['new'], requests: [$request]);

        $message = InboxMessage::fromArray($ada->notifications()->sole()->data);

        $this->assertNotNull($message);
        $this->assertSame('Shipped: Dark mode', $message->title);
        $this->assertSame('It’s live. You asked for this.', $message->body);
        $this->assertSame($entry->url(), $message->url);
        $this->assertSame('🚀', $message->icon);
    }

    public function test_inbox_preferences_are_respected_when_the_inbox_is_installed(): void
    {
        (require __DIR__.'/../../vendor/ruvelo/laravel-inbox/database/migrations/2026_10_08_000000_create_inbox_preferences_table.php')->up();
        Inbox::preferences([RequestStatusChanged::class => ['label' => 'Requests you voted for', 'channels' => ['mail', 'database']]]);

        try {
            $ada = $this->user();
            $request = Feedback::post($ada, 'Dark mode');
            $notification = new RequestStatusChanged($request, null, 'shipped');

            $this->assertSame(['database', 'mail'], $notification->via($ada));

            Inbox::updatePreferences($ada, [RequestStatusChanged::class => ['mail' => false]]);
            $this->assertSame(['database'], $notification->via($ada));
        } finally {
            Inbox::flush();
        }
    }
}
