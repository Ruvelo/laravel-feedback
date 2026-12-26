<?php

declare(strict_types=1);

namespace Ruvelo\Feedback\Tests\Feature;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Vite;
use Ruvelo\Feedback\Feedback;
use Ruvelo\Feedback\Models\Comment;
use Ruvelo\Feedback\Models\FeatureRequest;
use Ruvelo\Feedback\Models\Vote;
use Ruvelo\Feedback\Tests\TestCase;

class HardeningTest extends TestCase
{
    public function test_strings_are_translatable(): void
    {
        __('feedback::feedback.nav.feedback'); // load the package's lines first
        app('translator')->addLines([
            'feedback.board.heading' => 'Dites-nous quoi construire',
            'feedback.vote.count' => '{1} :count voix|[0,*] :count voix',
            'feedback.widget.label' => 'Nouveautés',
        ], 'en', 'feedback');
        Feedback::post($this->user(), 'Dark mode');

        $this->get('/feedback')->assertSee('Dites-nous quoi construire')->assertSee('1 voix');
        $this->assertStringContainsString('Nouveautés', Blade::render('<x-feedback::whats-new />'));
    }

    public function test_search_ignores_case(): void
    {
        Feedback::post($this->user(), 'Dark Mode');

        $this->assertSame(['Dark Mode'], Feedback::requests()->matching('dark mode')->pluck('title')->all());
        $this->assertSame(['Dark Mode'], Feedback::similar('DARK theme')->pluck('title')->all());
    }

    public function test_inline_tags_carry_the_csp_nonce_and_no_inline_handlers(): void
    {
        Vite::useCspNonce('n0nce');
        $this->managers('Mia Boss');
        $mia = $this->user('Mia Boss');
        $request = Feedback::post($mia, 'Dark mode');
        Feedback::comment($request, $mia, 'Me too');

        foreach ([$request->url(), route('feedback.manage.requests'), route('feedback.manage.taxonomy')] as $url) {
            $html = (string) $this->actingAs($mia)->get($url)->assertOk()->getContent();

            $this->assertSame(substr_count($html, '<style'), preg_match_all('/<style[^>]*\bnonce="n0nce"/', $html), $url);
            $this->assertSame(substr_count($html, '<script'), preg_match_all('/<script[^>]*\bnonce="n0nce"/', $html), $url);
            $this->assertDoesNotMatchRegularExpression('/\son(submit|change|click)=/', $html, $url);
        }

        $widget = Blade::render('<x-feedback::whats-new />');
        $this->assertSame(1, preg_match_all('/<script[^>]*\bnonce="n0nce"/', $widget));
    }

    public function test_pruning_is_off_by_default(): void
    {
        config(['feedback.board.require_approval' => true]);
        Carbon::setTestNow('2026-01-01');
        Feedback::post($this->user(), 'Spam');
        Carbon::setTestNow('2027-01-01');

        $this->artisan('model:prune', ['--model' => [FeatureRequest::class]])->assertSuccessful();

        $this->assertSame(1, FeatureRequest::query()->count());
    }

    public function test_pruning_deletes_requests_left_waiting_for_approval(): void
    {
        config(['feedback.board.require_approval' => true, 'feedback.prune.after_days' => 30]);
        $ada = $this->user();
        $tom = $this->user('Tom Reyes');

        Carbon::setTestNow('2026-01-01');
        $stale = Feedback::post($ada, 'Buy cheap pills');
        Feedback::comment($stale, $tom, 'Hmm');
        $approved = Feedback::approve(Feedback::post($ada, 'Dark mode'));
        Carbon::setTestNow('2026-01-25');
        $fresh = Feedback::post($tom, 'CSV export');
        Carbon::setTestNow('2026-02-10');

        $this->artisan('model:prune', ['--model' => [FeatureRequest::class]])->assertSuccessful();

        $this->assertSame([$approved->id, $fresh->id], FeatureRequest::query()->orderBy('id')->pluck('id')->all());
        $this->assertSame(0, Vote::query()->where('request_id', $stale->id)->count());
        $this->assertSame(0, Comment::query()->where('request_id', $stale->id)->count());
    }
}
