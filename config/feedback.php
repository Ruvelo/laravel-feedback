<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Name
    |--------------------------------------------------------------------------
    |
    | Shown in the header, page titles and the changelog feeds. Usually your
    | product's name.
    |
    */

    'name' => env('FEEDBACK_NAME', env('APP_NAME', 'Feedback')),

    /*
    |--------------------------------------------------------------------------
    | Sections
    |--------------------------------------------------------------------------
    |
    | The three public pages share one layout, with a tab for each section
    | that's on. Turn any of them off: a changelog-only site, or a board
    | without a public roadmap. The admin area stays available either way.
    |
    */

    'sections' => [
        'board' => true,
        'roadmap' => true,
        'changelog' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Routing
    |--------------------------------------------------------------------------
    |
    | Everything lives under `path` (e.g. /feedback) and guests can read it:
    | `middleware` wraps every route, so add `auth` to make it private.
    | Posting, voting and commenting need a signed-in user. The admin area
    | is under `{path}/manage` and needs the `feedback-manage` gate, which
    | lets nobody in until you define it; `manage_middleware` is added on
    | top. Set `routes` to false to register your own.
    |
    */

    'routes' => true,

    'path' => env('FEEDBACK_PATH', 'feedback'),

    'domain' => null,

    'middleware' => ['web'],

    'manage_middleware' => [],

    /*
    |--------------------------------------------------------------------------
    | Your layout
    |--------------------------------------------------------------------------
    |
    | By default the pages stand on their own. Name one of your layouts
    | (e.g. `layouts.app`) and they sit inside that layout's `section`,
    | under your header and above your footer. Their styles and <head>
    | tags go in `head_section` if you name one, else the styles go at the
    | top of the pages and the tags in a `feedback-head` stack if your
    | layout has one. They take your colours from the --ruvelo-* CSS
    | variables (see the README). The RUVELO_* settings are shared by
    | every Ruvelo package with pages. `app` adds a link back to your
    | product in the header.
    |
    */

    'layout' => [
        'view' => env('FEEDBACK_LAYOUT', env('RUVELO_LAYOUT')),
        'section' => env('FEEDBACK_SECTION', env('RUVELO_SECTION', 'content')),
        'head_section' => env('FEEDBACK_HEAD_SECTION', env('RUVELO_HEAD_SECTION')),
    ],

    'app' => [
        'label' => null,
        'url' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Statuses
    |--------------------------------------------------------------------------
    |
    | Every request has one. Change the labels and colours freely, or add
    | your own; keep the keys of the five built-in ones, which the package
    | relies on (`under_review` is where new requests start, `shipped`
    | links to the changelog). A colour is one of accent, lilac, success,
    | warning, danger or neutral (each with a light and dark shade), or a
    | hex colour.
    |
    | `open` statuses are the board's default filter. Requests in `locked`
    | statuses take no new votes.
    |
    */

    'statuses' => [
        'under_review' => ['label' => 'Under review', 'color' => 'neutral'],
        'planned' => ['label' => 'Planned', 'color' => 'lilac'],
        'in_progress' => ['label' => 'In progress', 'color' => 'warning'],
        'shipped' => ['label' => 'Shipped', 'color' => 'success'],
        'closed' => ['label' => 'Closed', 'color' => 'danger'],
    ],

    'open_statuses' => ['under_review', 'planned', 'in_progress'],

    'locked_statuses' => ['shipped', 'closed'],

    /*
    |--------------------------------------------------------------------------
    | Board
    |--------------------------------------------------------------------------
    |
    | `sort` is the default order: top (most votes), new, or trending (most
    | votes in the last `trending_days`). With `require_approval`, new
    | requests wait in the admin queue until a manager approves them; their
    | author still sees them. Managers' own requests are approved at once.
    |
    */

    'board' => [
        'sort' => 'top',
        'trending_days' => 14,
        'per_page' => 20,
        'require_approval' => false,
        'similar' => 5,
    ],

    /*
    |--------------------------------------------------------------------------
    | Roadmap
    |--------------------------------------------------------------------------
    |
    | The columns, left to right, and how many requests each shows (most
    | votes first, or most recently shipped for `shipped`).
    |
    */

    'roadmap' => [
        'statuses' => ['planned', 'in_progress', 'shipped'],
        'limit' => 20,
    ],

    /*
    |--------------------------------------------------------------------------
    | Changelog
    |--------------------------------------------------------------------------
    |
    | `labels` are the tags an entry can carry; change the wording or add
    | your own (colours as for statuses). `feed` sets how many entries the
    | RSS and Atom feeds hold.
    |
    */

    'changelog' => [
        'labels' => [
            'new' => ['label' => 'New', 'color' => 'accent'],
            'improved' => ['label' => 'Improved', 'color' => 'lilac'],
            'fixed' => ['label' => 'Fixed', 'color' => 'success'],
        ],
        'per_page' => 10,
        'feed' => 20,
    ],

    /*
    |--------------------------------------------------------------------------
    | "What's new" widget
    |--------------------------------------------------------------------------
    |
    | <x-feedback::whats-new /> shows the latest `limit` entries and counts
    | the ones published since the viewer last looked. Someone who has
    | never looked sees entries from the last `fresh_days` as new.
    |
    */

    'widget' => [
        'limit' => 5,
        'fresh_days' => 30,
    ],

    /*
    |--------------------------------------------------------------------------
    | Comments
    |--------------------------------------------------------------------------
    |
    | `builtin` is a simple thread with replies and Markdown. `ruvelo` uses
    | ruvelo/laravel-comments (reactions, mentions, moderation) when it's
    | installed; `auto` picks it when it's there, else the built-in one.
    | null turns comments off.
    |
    */

    'comments' => [
        'driver' => env('FEEDBACK_COMMENTS', 'auto'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    |
    | When a request changes status, its author and voters hear about it
    | (except whoever made the change). Standard Laravel notifications with
    | `title`, `body` and `url` in toArray(), so ruvelo/laravel-inbox shows
    | them. The `database` channel is skipped if your app has no
    | notifications table yet. `statuses` limits which changes notify; null
    | means all of them. With ruvelo/laravel-inbox installed, people's
    | choices on its preferences page are respected too (register the
    | RequestStatusChanged type there to offer a switch).
    |
    */

    'notifications' => [
        'enabled' => (bool) env('FEEDBACK_NOTIFICATIONS', true),
        'channels' => ['database', 'mail'],
        'statuses' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Shipping
    |--------------------------------------------------------------------------
    |
    | Off by default. With `draft_changelog` on (FEEDBACK_DRAFT_CHANGELOG),
    | marking a request shipped without picking a changelog entry drafts one
    | for it: titled after the request, prefilled with what was asked and a
    | link back, tagged with `label`, and linked, so publishing it later
    | links the request from the changelog. Nothing is drafted while the
    | changelog section is off.
    |
    | `notify` is when voters hear "Shipped": 'shipped' (as soon as you mark
    | it) or 'published' (once its changelog entry is live, so the
    | notification links to it; requests shipped without an entry are still
    | announced right away).
    |
    */

    'shipping' => [
        'draft_changelog' => (bool) env('FEEDBACK_DRAFT_CHANGELOG', false),
        'label' => 'new',
        'notify' => env('FEEDBACK_SHIPPED_NOTIFY', 'shipped'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Spam and abuse
    |--------------------------------------------------------------------------
    |
    | Per user, per minute, through the routes (the PHP API is not limited).
    | `honeypot` names a hidden field people never fill in; posts that fill
    | it are quietly dropped. null turns it off.
    |
    */

    'rate_limits' => [
        'requests' => 5,
        'comments' => 10,
        'votes' => 60,
    ],

    'honeypot' => 'website',

    'max_length' => [
        'title' => 160,
        'body' => 10000,
        'comment' => 5000,
    ],

    /*
    |--------------------------------------------------------------------------
    | Pruning
    |--------------------------------------------------------------------------
    |
    | With `board.require_approval` on, requests nobody approved can pile up.
    | Set `after_days` to delete those still waiting after that many days
    | (with their votes and comments) when `model:prune` runs. Schedule:
    | `php artisan model:prune --model="Ruvelo\Feedback\Models\FeatureRequest"`.
    | null (the default) never deletes anything.
    |
    */

    'prune' => [
        'after_days' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | People
    |--------------------------------------------------------------------------
    |
    | The attribute shown as a person's name.
    |
    */

    'name_attribute' => 'name',

    /*
    |--------------------------------------------------------------------------
    | JSON API
    |--------------------------------------------------------------------------
    |
    | Off by default. Reads are public (`middleware`). Writes also need
    | `write_middleware`: a signed-in user for voting, posting and
    | commenting, plus the `feedback-manage` gate for the rest. The default
    | expects Laravel Sanctum; use ['web'] for both to rely on the session
    | from an Inertia or Livewire app on the same domain.
    |
    */

    'api' => [
        'enabled' => (bool) env('FEEDBACK_API', false),
        'prefix' => 'api/feedback',
        'middleware' => ['api'],
        'write_middleware' => ['auth:sanctum'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Markdown
    |--------------------------------------------------------------------------
    |
    | Extra CommonMark extensions (class names or instances) and options
    | merged over the defaults. Raw HTML is always escaped and unsafe links
    | are always dropped. In requests and comments, images become links so
    | readers never load a stranger's URL; changelog entries show them.
    |
    */

    'markdown' => [
        'extensions' => [],
        'options' => [],
    ],

    /*
    |--------------------------------------------------------------------------
    | Storage
    |--------------------------------------------------------------------------
    |
    | Tables are {prefix}requests, {prefix}votes, {prefix}comments,
    | {prefix}status_changes, {prefix}categories, {prefix}tags,
    | {prefix}request_tag, {prefix}entries and {prefix}seen. Set `run_migrations` to false if you publish the
    | migration and run it yourself.
    |
    */

    'table_prefix' => 'feedback_',

    'run_migrations' => true,

];
