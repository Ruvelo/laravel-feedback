<?php

declare(strict_types=1);

namespace Ruvelo\Feedback\Tests\Feature;

use Illuminate\Support\Facades\Vite;
use Ruvelo\Feedback\Feedback;
use Ruvelo\Feedback\Tests\TestCase;

final class YourLayoutTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);
        $app['view']->addLocation(__DIR__.'/../Fixtures/views');
    }

    public function test_without_a_layout_the_pages_stand_on_their_own(): void
    {
        Feedback::post($this->user(), 'Dark mode');

        $this->get('/feedback')->assertOk()
            ->assertSee('<body class="ruvelo-feedback fb">', false)
            ->assertSee('Dark mode')
            ->assertSee('prefers-color-scheme', false)
            ->assertDontSee('ruvelo-feedback--embedded')
            ->assertDontSee('var(--ruvelo-bg', false);
    }

    public function test_inside_your_layout_between_your_header_and_footer(): void
    {
        config(['feedback.layout.view' => 'site']);
        Feedback::post($this->user(), 'Dark mode');

        $html = $this->get('/feedback')->assertOk()
            ->assertSeeInOrder(["The site's header", 'ruvelo-feedback--embedded', 'fb-top', 'Dark mode', "The site's footer"], false)
            ->assertSee('<title>Feedback · Site</title>', false)
            ->assertSee('var(--ruvelo-accent', false)
            ->getContent();

        // It leaves your page alone: no colour scheme, no OS dark mode, and only one copy of the page.
        $this->assertStringNotContainsString('color-scheme', $html);
        $this->assertStringNotContainsString('prefers-color-scheme', $html);
        $this->assertSame(1, substr_count($html, 'class="fb-top"'));
    }

    public function test_styles_and_head_tags_go_in_your_head_section_when_you_name_one(): void
    {
        config(['feedback.layout.view' => 'site', 'feedback.layout.head_section' => 'head']);

        $this->get('/feedback')->assertOk()
            ->assertSeeInOrder(['<head>', '<meta name="description"', '<style', '</head>', "The site's header", 'ruvelo-feedback--embedded'], false);
    }

    public function test_any_section_name_works(): void
    {
        config(['feedback.layout.view' => 'host', 'feedback.layout.section' => 'main']);

        $this->get('/feedback')->assertOk()
            ->assertSeeInOrder(['Host navigation', 'ruvelo-feedback--embedded', 'fb-top'], false)
            ->assertSee('<meta name="description"', false); // through the feedback-head stack
    }

    public function test_the_shared_ruvelo_settings_work_and_feedback_ones_win(): void
    {
        $this->assertSame('content', config('feedback.layout.section'));

        putenv('RUVELO_LAYOUT=site');
        putenv('RUVELO_SECTION=body');
        putenv('FEEDBACK_SECTION=main');
        try {
            $config = require __DIR__.'/../../config/feedback.php';
        } finally {
            putenv('RUVELO_LAYOUT');
            putenv('RUVELO_SECTION');
            putenv('FEEDBACK_SECTION');
        }

        $this->assertSame(['view' => 'site', 'section' => 'main', 'head_section' => null], $config['layout']);
    }

    public function test_a_broken_layout_still_lets_managers_in(): void
    {
        $this->managers('Maya Okafor');
        config(['feedback.layout.view' => 'broken']);

        $this->actingAs($this->user('Maya Okafor'))->get('/feedback/manage')->assertOk()
            ->assertSee('<body class="ruvelo-feedback fb">', false);
    }

    public function test_the_style_and_script_tags_carry_the_csp_nonce_inside_your_layout(): void
    {
        config(['feedback.layout.view' => 'site']);
        Vite::useCspNonce('n0nce');

        $html = (string) $this->get('/feedback')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<style\s+nonce="n0nce"/', $html);
        $this->assertMatchesRegularExpression('/<script\s+nonce="n0nce"/', $html);
    }
}
