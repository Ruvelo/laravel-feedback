<p align="center">
  <a href="https://ruvelo.github.io/laravel-feedback/"><img src="art/banner.png" alt="Laravel Feedback: a feedback board, public roadmap and changelog for your Laravel app" width="100%"></a>
</p>

<p align="center">
  <a href="https://ruvelo.github.io/laravel-feedback/"><strong>Live demo</strong></a> &nbsp;&nbsp;&nbsp;
  <a href="#configuration"><strong>Configuration</strong></a> &nbsp;&nbsp;&nbsp;
  <a href="#for-developers"><strong>Developer guide</strong></a> &nbsp;&nbsp;&nbsp;
  <a href="CHANGELOG.md"><strong>Changelog</strong></a>
</p>

<p align="center">
  <a href="https://github.com/Ruvelo/laravel-feedback/actions/workflows/tests.yml"><img src="https://github.com/Ruvelo/laravel-feedback/actions/workflows/tests.yml/badge.svg" alt="Tests"></a>
  <img src="https://img.shields.io/badge/Laravel-12%20%7C%2013-3d4eff" alt="Laravel 12 | 13">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-3d4eff" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/PHPStan-level%208-3d4eff" alt="PHPStan level 8">
  <a href="LICENSE"><img src="https://img.shields.io/badge/license-MIT-3d4eff" alt="MIT license"></a>
</p>

# Laravel Feedback

A feedback board, public roadmap and changelog for your Laravel app, in your own database.

Built to [the Ruvelo Five](https://ruvelo.github.io/#five): compact, correct, clear, complete, customisable.

## Quick start

```
composer require ruvelo/laravel-feedback
php artisan migrate
```

Then open `/feedback`. To let your team manage requests, define one gate, for example in your `AppServiceProvider`:

```php
use Illuminate\Support\Facades\Gate;

Gate::define('feedback-manage', fn ($user) => $user->is_admin);
```

That's it. Signed-in users can post requests, vote and comment; guests can read. Managers get a **Manage** button and the admin area at `/feedback/manage`. Want a look first? Click around the [live demo](https://ruvelo.github.io/laravel-feedback/).

## What you get

- A board where people post requests and vote, with categories, tags, search and sorting.
- Similar requests shown while someone types, and merging for the duplicates that slip through.
- Statuses (Under review, Planned, In progress, Shipped, Closed) with public notes.
- A public roadmap, straight from the board.
- A changelog with labels, cover images, scheduling, and RSS and Atom feeds.
- A "What's new" widget for your app's header.
- Authors and voters are notified when a request changes status.
- Safe by default, works without JavaScript, light and dark.

## Optional features

### Changelog drafts when you ship

Marking a request shipped can draft a changelog entry for it, prefilled and linked, ready for you to edit and publish. Off by default: set `FEEDBACK_DRAFT_CHANGELOG=true`. [Details](#shipped--changelog--voters).

### Inbox and richer comments

With [ruvelo/laravel-inbox](https://github.com/Ruvelo/laravel-inbox) installed, status changes show up in its bell and inbox; with [ruvelo/laravel-comments](https://github.com/Ruvelo/laravel-comments), requests get its threads (reactions, mentions, moderation). Nothing to switch on: install the package. [Details](#integrations).

### JSON API for apps

The board and changelog over JSON, for SPAs and mobile apps. Off by default: set `FEEDBACK_API=true`. [Details](#json-api).
## A quick tour

<img src="art/screenshot-board.png" alt="The feedback board: requests with vote buttons, status chips and comment counts, filters by status, category and tag, and Top, New and Trending sorting">

**A board people actually use.** Requests with one-click votes, filtered by status, category and tag, sorted by top, new or trending. Pinned requests stay on top. Guests can read everything; voting and posting need a sign-in.

<img src="art/screenshot-similar.png" alt="The Suggest a feature form listing similar requests while the title is typed">

**Fewer duplicates.** While someone types a title, similar requests appear with their votes, so they vote instead of posting the same idea again. When duplicates slip through, merge them: votes carry over and nobody is counted twice.

<img src="art/screenshot-request.png" alt="A shipped request with its vote count, description, a Shipped panel linking to the changelog entry, its history and comments">

**Every request tells its story.** Status history, the team's public notes, threaded comments with Markdown (team replies are marked), and a link to the changelog entry it shipped in.

<img src="art/screenshot-roadmap.png" alt="The roadmap: Planned, In progress and Shipped columns of requests with vote counts">

**A public roadmap** of what's planned, in progress and shipped, straight from the board. Columns on desktop, stacked on phones.

<img src="art/screenshot-changelog.png" alt="The changelog: dated entries with New, Improved and Fixed labels, a cover image and Markdown body">

**A changelog with feeds.** Markdown entries with labels (New, Improved, Fixed), cover images, and the requests they answer. RSS and Atom included.

<img src="art/screenshot-widget.png" alt="A pretend Halyard app with the What's new dropdown open, showing three new updates">

**"What's new" in your app.** `<x-feedback::whats-new />` shows how many updates each user hasn't seen and a dropdown of the latest. Without JavaScript it's a link to the changelog.

<img src="art/screenshot-manage.png" alt="A request page as a manager sees it, with a panel to change status with a public note, pin, merge, edit or delete">

**Close the loop.** Change a status with a public note, or publish a changelog entry that ships the linked requests: the author and every voter get a Laravel notification (database and mail). Its `title`, `body` and `url` show up in [ruvelo/laravel-inbox](https://github.com/Ruvelo/laravel-inbox) with no setup.

<table>
  <tr>
    <td width="50%"><img src="art/screenshot-editor.png" alt="The changelog editor with a live preview"></td>
    <td width="50%"><img src="art/screenshot-stats.png" alt="Stats: open and shipped requests, votes per week and the top requests"></td>
  </tr>
  <tr>
    <td><strong>A changelog editor</strong> with live preview, labels, scheduling and the requests it ships.</td>
    <td><strong>Simple stats</strong>: votes per week, top open requests, requests by status.</td>
  </tr>
  <tr>
    <td width="50%"><img src="art/screenshot-dark.png" alt="A request page in dark mode"></td>
    <td width="50%"><img src="art/screenshot-mobile.png" alt="The roadmap on a phone"></td>
  </tr>
  <tr>
    <td><strong>Light and dark</strong>, following each visitor's system setting.</td>
    <td><strong>Mobile first</strong>, down to 360px.</td>
  </tr>
</table>

<a id="features"></a>

## Full feature list

- **Feedback board**: requests with a title and Markdown description, one vote per person (enforced by a unique index), categories and tags, filters, search, and top, new and trending sorts. Pin what matters.
- **Similar requests** as you type a title, and **merging** that carries votes and comments over.
- **Statuses**: Under review, Planned, In progress, Shipped and Closed, with your own labels and colours, or extra statuses of your own. Shipped and closed requests stop taking votes.
- **Comments**: simple threads with replies and Markdown, or [ruvelo/laravel-comments](https://github.com/Ruvelo/laravel-comments) (reactions, mentions, moderation) when it's installed.
- **Public roadmap**: your planned, in-progress and shipped requests as columns.
- **Changelog**: Markdown entries with labels, cover images, drafts and scheduling, linked requests, RSS and Atom feeds.
- **"What's new" widget**: an unread badge per user (a last-seen time; a cookie for guests) and a dropdown of recent entries.
- **Shipped → changelog → voters, in one step**: marking a request shipped can draft a changelog entry for it (titled, prefilled with what was asked and a link back, and linked; off until you set `FEEDBACK_DRAFT_CHANGELOG=true`), and its voters get a notification, right away or once the entry is published, your choice.
- **Notifications** for authors and voters when a request changes status or ships, through any Laravel channels. They show up in [ruvelo/laravel-inbox](https://github.com/Ruvelo/laravel-inbox) with no setup, and respect its per-person preferences.
- **Admin area**: an approval queue (optional), status changes with public notes, merging, editing, categories and tags, the changelog editor and stats.
- **Safe by default**: everything escaped, raw HTML in Markdown escaped, `javascript:` links dropped, images in user posts turned into links. Rate limits and a honeypot on every public write. Guests trying to write go to your `login` route, or get a 403: never a 500.
- **Works without JavaScript**, and gets better with it: votes, similar requests, replies and the editor preview happen in place.
- **For developers**: a typed PHP API, events for every change, typed exceptions, factories, a JSON API, and [Laravel Boost](https://laravel.com/docs/boost) guidelines.
- **Ruvelo house style**: scoped styles that never leak into your app, themable with CSS variables, or rendered inside your own layout.

<a id="getting-started"></a>

## Setting it up

**1. Install and migrate**, as above. The board is at `/feedback`, the roadmap at `/feedback/roadmap` and the changelog at `/feedback/changelog`.

**2. Let your team manage it.** Nobody can until you define the gate, for example in your `AppServiceProvider`:

```php
use Illuminate\Support\Facades\Gate;

Gate::define('feedback-manage', fn ($user) => $user->is_admin);
```

Managers see a **Manage** button, a panel on every request, and the admin area at `/feedback/manage`.

**3. Notifications.** When a request changes status, its author and voters get a `RequestStatusChanged` notification through the `database` and `mail` channels. Your user model needs the `Notifiable` trait, and the database channel needs the notifications table (`php artisan make:notifications-table && php artisan migrate`); until it exists, that channel is skipped.

**4. Add "What's new" to your header:**

```blade
<header>
    …
    <a href="{{ route('feedback.home') }}">Feedback</a>
    <x-feedback::whats-new />
</header>
```

It brings its own styles and script, once per page. Options: `:limit="3"`, `label="Updates"`, `data-theme="light"` for a light-only app.

## Who can do what

| Gate | Arguments | Default |
|---|---|---|
| `feedback-manage` | `$user` | Nobody, until you define it |
| `feedback-post` | `$user` | Any signed-in user |
| `feedback-vote` | `$user, $request` | Any signed-in user |
| `feedback-comment` | `$user, $request` | Any signed-in user |

Define a gate with the same name to decide yourself, e.g. `Gate::define('feedback-post', fn ($user) => $user->hasVerifiedEmail())`. Comments can be deleted by their author or a manager.

## Making it look like your app

Two lines in `.env` put the pages inside your own layout, under your header and above your footer:

```
FEEDBACK_LAYOUT=layouts.app
FEEDBACK_SECTION=content
```

`FEEDBACK_LAYOUT` is your Blade layout and `FEEDBACK_SECTION` the section it prints the pages in (`content` by default). The styles are printed at the top of the pages and the meta tags go to a `feedback-head` stack if your layout has one; set `FEEDBACK_HEAD_SECTION=head` to put both in your layout's `<head>` section instead. Page titles go in your layout's `title` section. If your layout fails to render an admin page, that page is shown on its own instead.

Then give it your colours, once, in your own CSS:

```css
:root {
    --ruvelo-bg: var(--your-background);
    --ruvelo-ink: var(--your-text);
    --ruvelo-line: var(--your-borders);
    --ruvelo-muted: var(--your-secondary-text);
    --ruvelo-accent: var(--your-brand);
    --ruvelo-on-accent: #fff;            /* text on the accent */
    --ruvelo-font: var(--your-font);
    --ruvelo-mono: var(--your-code-font);
    --ruvelo-radius: 10px;
    --ruvelo-sticky-top: 76px;           /* height of a sticky header, if you have one */
}
```

Point them at your own variables and the pages follow your dark mode, whatever switches it; the "What's new" widget takes the accent, font and radius too. Every one is optional; the other shades are worked out from them. The pages don't change the rest of yours: their rules only apply inside `.ruvelo-feedback`, and every class starts with `fb-`.

These settings are shared by every Ruvelo package with pages: `RUVELO_LAYOUT`, `RUVELO_SECTION` and `RUVELO_HEAD_SECTION` work for all of them, and the `FEEDBACK_*` ones override them here alone. Nothing is copied into your app, so updates keep working.

Without `FEEDBACK_LAYOUT` the pages stand on their own in the Ruvelo house style, light or dark with the system. To change it beyond that, publish the views (`php artisan vendor:publish --tag=feedback-views`) and edit them in `resources/views/vendor/feedback`: the board, request, roadmap and changelog pages, the admin area in `manage/`, the widget in `components/whats-new.blade.php`, and the `partials/` they're built from. You then keep them up to date yourself.

**Translations.** Every string on the public pages (board, request, roadmap, changelog), the "What's new" widget, the flash messages and the status e-mails comes from `lang/en/feedback.php`, read with `__('feedback::feedback.…')`. Publish it and copy `en` to your locale:

```
php artisan vendor:publish --tag=feedback-lang
```

The files land in `lang/vendor/feedback/{locale}/feedback.php`. Status and changelog label names stay in the config (`statuses`, `changelog.labels`), so set those per app. The admin area (Manage), the JSON API and exception messages are still English only.

**Content Security Policy.** The inline `<style>` and `<script>` tags carry Laravel's Vite nonce (`Vite::useCspNonce()`) when you set one, and there are no inline event handlers: confirmations use `data-feedback-confirm` and the status filter `data-feedback-autosubmit`. A few elements still carry `style` attributes, so a policy with `style-src` needs `'unsafe-inline'` for attributes (`style-src-attr`).

**Pruning.** With `board.require_approval` on, requests nobody approved can pile up. Set `prune.after_days` and schedule the prune command, and those still waiting after that many days are deleted with their votes and comments:

```php
// routes/console.php
Schedule::command('model:prune', ['--model' => [\Ruvelo\Feedback\Models\FeatureRequest::class]])->daily();
```

It's off (`null`) by default, and never touches approved requests.

## Integrations

### Shipped → changelog → voters

Drafting is off by default. Turn it on in `.env`:

```
FEEDBACK_DRAFT_CHANGELOG=true
```

Then shipping closes the loop by itself:

1. **Mark a request shipped** (the manage panel, `Feedback::ship($request)`, or the JSON API) without picking an entry, and a **draft changelog entry** is created for it: titled after the request, labelled `new`, prefilled with what was asked and a link back to the request with its vote count, and linked to it. Edit it under **Manage › Changelog** and publish when you're ready. Pick an existing entry instead and it's linked as before; nothing is drafted for a request that already has one.
2. **Voters and the author get a `RequestStatusChanged` notification.** By default right away (`shipping.notify` = `shipped`): the notification links to the request while its entry is still a draft, or to the entry if it is already published. With `shipping.notify` = `published` they hear when the entry goes live, and the notification links straight to it; a request shipped with no entry at all is still announced right away. Nobody is told twice, nobody hears about their own change.

```php
use Ruvelo\Feedback\Feedback;

Feedback::ship($request, by: $admin);          // with drafting on: drafts and links an entry; tells voters
$entry = $request->entry;                      // the draft
Feedback::saveEntry($entry, ['body' => $notes, 'published_at' => now()]);   // goes live

Feedback::ship($request, $entry);              // or link one you already wrote
Feedback::draftEntry($request);                // just draft the entry, no status change
```

With drafting off (the default), shipping a request without an entry just changes its status and tells voters; `Feedback::draftEntry()` still drafts one when you ask. Listen for `EntryDrafted` to, say, ping the team in Slack.

### Feedback → inbox

Install [ruvelo/laravel-inbox](https://github.com/Ruvelo/laravel-inbox) and status changes show up in its inbox page and bell: the notification's database payload already has the shape it reads.

```json
{ "title": "Shipped: Dark mode", "body": "It’s live. You voted for this.", "url": "https://…/feedback/changelog/dark-mode-is-here",
  "icon": "🚀", "request_id": 12, "status": "shipped", "entry_id": 4 }
```

To let people switch these off on the inbox's preferences page, register the type; `RequestStatusChanged::via()` checks the inbox's choices whenever the inbox is installed:

```php
use Ruvelo\Feedback\Notifications\RequestStatusChanged;
use Ruvelo\Inbox\Inbox;

Inbox::preferences([
    RequestStatusChanged::class => [
        'label' => 'Requests you voted for',
        'description' => 'When something you asked for or voted for changes status or ships.',
        'channels' => ['mail', 'database'],
    ],
]);
```

The inbox is optional: without it the notification goes through `notifications.channels` as usual.

### Comments

With [ruvelo/laravel-comments](https://github.com/Ruvelo/laravel-comments) installed, requests use its threads (reactions, mentions, moderation); see `comments.driver`.

## For developers

### PHP API

`Ruvelo\Feedback\Feedback` is the one write path: the routes use it too, so counts stay right and events fire.

```php
use Ruvelo\Feedback\Feedback;

$request = Feedback::post($user, 'Dark mode', 'For **late** nights', category: 'Billing', tags: ['Enterprise']);
Feedback::vote($request, $other);            // true when added, false if they'd already voted
Feedback::unvote($request, $other);
Feedback::toggleVote($request, $other);      // whether they're voting now
Feedback::comment($request, $user, 'Me too', parent: $comment);
Feedback::changeStatus($request, 'planned', 'Starting in March.', by: $admin);   // notifies, unless notify: false
Feedback::ship($request, $entry, by: $admin);   // without $entry, drafts one if shipping.draft_changelog is on
Feedback::draftEntry($request);              // a linked draft entry, prefilled from the request
Feedback::merge($duplicate, into: $request, by: $admin);
Feedback::pin($request);
Feedback::update($request, ['title' => 'Dark theme', 'tags' => ['Quick win']]);
Feedback::approve($request);
Feedback::delete($request);

$entry = Feedback::publish('Dark mode is here', $markdown, ['new'], coverUrl: $url, requests: [$request]);
Feedback::saveEntry($entry, ['published_at' => null]);   // back to draft

Feedback::requests($viewer)->where('status', 'planned')->get();   // what $viewer may see
Feedback::similar('dark theme');
Feedback::roadmap();                         // ['planned' => Collection, …]
Feedback::changelog()->limit(5)->get();
Feedback::unreadCount($user);
Feedback::markSeen($user);
Feedback::stats();
Feedback::allows('feedback-vote', $user, $request);
Feedback::render('**Markdown**');            // the same safe HTML requests get
```

The PHP API doesn't check gates or rate limits, so imports and seeders aren't slowed down. Call `Feedback::allows()` (or `authorize()`, which throws `NotAllowed`) when acting for a user.

### JSON API

Off by default: set `FEEDBACK_API=true`. Reads are public and only show what the caller may see. Writes need `write_middleware` (Sanctum by default; use `['web']` for both `middleware` and `write_middleware` to rely on the session in an Inertia or Livewire app on the same domain). The web routes answer JSON too when asked (`Accept: application/json`), which is how the vote buttons work.

| Request | Who | Does |
|---|---|---|
| `GET /api/feedback/requests?status=&category=&tag=&q=&sort=&per_page=` | Anyone | The board, paginated |
| `GET /api/feedback/requests/{id}` | Anyone | One request with its `history` |
| `GET /api/feedback/requests/similar?q=` | Anyone | Similar requests |
| `GET /api/feedback/requests/{id}/comments` | Anyone | Comments with nested `replies` (built-in comments) |
| `GET /api/feedback/roadmap` | Anyone | Columns of requests |
| `GET /api/feedback/statuses`, `/categories`, `/tags` | Anyone | For filters |
| `GET /api/feedback/changelog?label=` | Anyone | Published entries |
| `GET /api/feedback/changelog/{slug}` | Anyone | One entry with its `requests` |
| `GET /api/feedback/changelog/whats-new?limit=&since=` | Anyone | `unread` and the latest `entries`, for your own widget |
| `POST /api/feedback/requests` | Signed in | Post `{title, body?, category?}` |
| `POST` / `DELETE /api/feedback/requests/{id}/vote` | Signed in | Vote / take it back. Returns `voted` and `votes` |
| `POST /api/feedback/requests/{id}/comments` | Signed in | Comment `{body, parent_id?}` |
| `POST /api/feedback/changelog/seen` | Signed in | Mark the changelog as seen |
| `PATCH /api/feedback/requests/{id}` | Managers | `{title?, body?, category?, tags?, status?, note?, notify?, entry?, pinned?}` |
| `POST /api/feedback/requests/{id}/merge` | Managers | `{into}` |
| `POST /api/feedback/requests/{id}/approve`, `DELETE …/{id}` | Managers | Approve, delete |
| `POST /api/feedback/changelog`, `PATCH` / `DELETE …/{id}` | Managers | Write entries `{title, body, labels, cover_url, published_at, requests, notify}` |

A request looks like this:

```json
{
  "id": 3, "title": "Usage-based billing", "slug": "usage-based-billing",
  "body": "We sell API access…", "html": "<p>We sell API access…</p>\n", "excerpt": "We sell API access…",
  "status": "shipped", "status_label": "Shipped", "status_note": null, "status_changed_at": "2026-10-06T09:12:00+00:00",
  "votes": 167, "comments": 4, "voted": true, "pinned": false, "approved": true, "locked": true,
  "author": { "name": "Priya Raman", "initials": "PR" },
  "category": { "name": "Billing", "slug": "billing" }, "tags": [{ "name": "Enterprise", "slug": "enterprise" }],
  "entry": { "title": "Usage-based billing is here", "url": "https://app.test/feedback/changelog/usage-based-billing-is-here" },
  "merged_into": null, "url": "https://app.test/feedback/requests/3-usage-based-billing",
  "created_at": "2026-07-12T10:00:00+00:00",
  "can": { "vote": false, "comment": true, "manage": false }
}
```

Errors are JSON: `401` for guests, `403` when a gate says no, `404` for what the caller can't see, `409` when voting is closed, `422` for validation (with `errors`), `429` when rate limited.

### Events

All in `Ruvelo\Feedback\Events`:

| Event | When |
|---|---|
| `RequestPosted` | A request is posted (check `$request->isApproved()`) |
| `RequestApproved` | A manager approves a waiting request |
| `RequestUpdated` | A manager edits it; `$changes` |
| `RequestVoted` | A vote is added or taken back: `$voter`, `$added` |
| `StatusChanged` | `$from`, `$to`, `$note`, `$by` |
| `RequestsMerged` | `$duplicate`, `$into`, `$movedVotes`, `$by` |
| `RequestPinned` | `$pinned` |
| `RequestDeleted` | It's gone, with its votes and comments |
| `CommentPosted`, `CommentDeleted` | Built-in comments |
| `EntrySaved` | A changelog entry is created or changed |
| `EntryPublished` | An entry goes live (once per entry) |
| `EntryDrafted` | Shipping drafted an entry for a request: `$entry`, `$request` |
| `EntryDeleted` | An entry is deleted |
| `CategorySaved`, `CategoryDeleted`, `TagSaved`, `TagDeleted` | Taxonomy changes |

### Exceptions

All extend `FeedbackException` and render themselves as the right response when thrown in a request: `VotingClosed` (409), `NotAllowed` (403), `InvalidInput`, `InvalidStatus`, `InvalidLabel`, `InvalidParent`, `CannotMerge` and `CategoryNotFound` (422).

### Notifications

`Ruvelo\Feedback\Notifications\RequestStatusChanged` is a regular notification. `toArray()` returns `title` ("Shipped: Usage-based billing"), `body`, `url` (the changelog entry for shipped requests, once it's published), `icon`, `request_id`, `status` and `entry_id` (when the url is the entry); `toMail()` is there for the `mail` channel. Nobody hears about their own change. With ruvelo/laravel-inbox installed, `via()` also respects each person's [inbox preferences](#feedback--inbox).

It's queued (`ShouldQueue`) and dispatched after the database transaction commits, so shipping a request with hundreds of voters never sends mail inside the web request. Run a queue worker in production; on the `sync` queue it sends right away.

### In your tests

```php
use Ruvelo\Feedback\Models\Entry;
use Ruvelo\Feedback\Models\FeatureRequest;

FeatureRequest::factory()->by($user)->create();
FeatureRequest::factory()->status('planned', 'Soon')->votedBy($a, $b)->create();
FeatureRequest::factory()->titled('Dark mode')->pending()->create();
Entry::factory()->labels('new', 'fixed')->create();
Entry::factory()->draft()->create();
```

## Using an AI coding agent?

The package ships [Laravel Boost](https://laravel.com/docs/boost) guidelines in `resources/boost/guidelines/core.blade.php`. With Boost installed (`composer require laravel/boost --dev`), run `php artisan boost:install` and pick `ruvelo/laravel-feedback` from the third-party packages (or `php artisan boost:update --discover` if Boost is already set up). Your agent then knows how to define the gates, add the widget, use the PHP and JSON APIs, and what not to do.

## Requirements

- PHP 8.3+
- Laravel 12 or 13
- Any database Laravel supports (CI runs the suite on SQLite, MySQL 8.4, MariaDB 11 and PostgreSQL 17)
- Optional: [`ruvelo/laravel-inbox`](https://github.com/Ruvelo/laravel-inbox) ^1.0 for an in-app inbox and bell, and [`ruvelo/laravel-comments`](https://github.com/Ruvelo/laravel-comments) ^1.1 for richer comments (see [Integrations](#integrations))

<a id="configuration"></a>

## Configuration reference

Publish the config file to change the defaults:

```
php artisan vendor:publish --tag=feedback-config
```

| Key | Default | |
|---|---|---|
| `name` | `APP_NAME` (`FEEDBACK_NAME`) | Shown in the header, titles and feeds |
| `sections.board` / `.roadmap` / `.changelog` | `true` | Switch a section off: its routes and tab go away |
| `path` | `feedback` (`FEEDBACK_PATH`) | URL prefix for everything |
| `domain` | `null` | Serve it on another (sub)domain |
| `middleware` | `['web']` | Every route. Add `auth` to make the whole portal private |
| `manage_middleware` | `[]` | Added to the admin area, on top of the gate |
| `routes` | `true` | Set to `false` to register routes yourself (copy `routes/web.php`) |
| `layout.view` / `.section` / `.head_section` | `null` / `content` / `null` (`FEEDBACK_LAYOUT`, `FEEDBACK_SECTION`, `FEEDBACK_HEAD_SECTION`, or the shared `RUVELO_*`) | The pages [in your layout](#making-it-look-like-your-app). `null` uses the package's page |
| `app.label` / `app.url` | `null` | A link back to your app in the header |
| `statuses` | five built-in | Key ⇒ `label` and `color` (`accent`, `lilac`, `success`, `warning`, `danger`, `neutral`, or a hex colour). Keep the built-in keys; add your own |
| `open_statuses` | under review, planned, in progress | The board's default filter |
| `locked_statuses` | shipped, closed | No new votes in these |
| `board.sort` | `top` | Default sort: `top`, `new` or `trending` |
| `board.trending_days` | `14` | What "trending" counts |
| `board.per_page` | `20` | Requests per page |
| `board.require_approval` | `false` | Hold new requests for a manager |
| `board.similar` | `5` | How many similar requests to suggest |
| `roadmap.statuses` / `.limit` | planned, in progress, shipped / `20` | The roadmap's columns and their length |
| `changelog.labels` | New, Improved, Fixed | Key ⇒ `label` and `color` |
| `changelog.per_page` / `.feed` | `10` / `20` | Entries per page and in the feeds |
| `widget.limit` / `.fresh_days` | `5` / `30` | Entries in the dropdown; what counts as new for someone who never looked |
| `comments.driver` | `auto` (`FEEDBACK_COMMENTS`) | `builtin`, `ruvelo` (ruvelo/laravel-comments), `auto` (ruvelo when installed), or `null` for none |
| `notifications.enabled` | `true` (`FEEDBACK_NOTIFICATIONS`) | Tell authors and voters about status changes |
| `notifications.channels` | `['database', 'mail']` | Any Laravel channels |
| `notifications.statuses` | `null` | Only notify for these statuses; `null` for all |
| `shipping.draft_changelog` | `false` (`FEEDBACK_DRAFT_CHANGELOG`) | Shipping a request with no changelog entry drafts one for it, linked. Never while the changelog section is off |
| `shipping.label` | `new` | The changelog label the drafted entry gets (a key of `changelog.labels`; an unknown key means none) |
| `shipping.notify` | `shipped` (`FEEDBACK_SHIPPED_NOTIFY`) | When voters hear "Shipped": `shipped` (as soon as you mark it) or `published` (once its changelog entry is live, linking to it) |
| `rate_limits.requests` / `.comments` / `.votes` | `5` / `10` / `60` | Per user per minute, through the routes. `null` turns one off |
| `honeypot` | `website` | Hidden field name; posts that fill it are dropped. `null` turns it off |
| `max_length.title` / `.body` / `.comment` | `160` / `10000` / `5000` | Characters |
| `prune.after_days` | `null` | Delete requests still waiting for approval after this many days, when `model:prune` runs. `null` never deletes |
| `name_attribute` | `name` | The user attribute shown as a name |
| `api.enabled` | `false` (`FEEDBACK_API`) | Turn on the JSON API |
| `api.prefix` / `.middleware` / `.write_middleware` | `api/feedback` / `['api']` / `['auth:sanctum']` | Where it lives and how writes authenticate |
| `markdown.extensions` / `.options` | `[]` | Extra CommonMark extensions and options. `html_input` and `allow_unsafe_links` can't be loosened |
| `table_prefix` | `feedback_` | Tables: requests, votes, comments, status_changes, categories, tags, request_tag, entries, seen |
| `run_migrations` | `true` | Set to `false` if you publish and run the migration yourself (`--tag=feedback-migrations`) |

## Upgrading

### From 1.2 to the next release

Nothing to change. If you published the config and set `layout` to a view name, it keeps working as before; to use `FEEDBACK_LAYOUT`, the `--ruvelo-*` colours and `head_section`, replace its `layout` and `section` lines with the new `layout` block. A few classes gained the `fb-` prefix (`fb-num`, `fb-is-pinned`, `fb-is-locked`, `fb-is-official`, `fb-is-voted`, `fb-is-new`); views you published keep working, as long as you published their `partials/styles.blade.php` with them.

### From 1.1 to 1.2

Nothing to change. English pages read the same. If you published the views, re-publish them (or copy the changes) to get translations and the CSP nonce; old copies keep working, except that the vote button's live label needs the new `data-feedback-title` attribute on the vote form (`partials/vote.blade.php`). Search and "Similar requests" now ignore case on PostgreSQL, and the changelog's label filter works there.

### From 1.1.0 to 1.1.1

Shipping no longer drafts a changelog entry unless you ask for it. To keep 1.1.0's behaviour, set `FEEDBACK_DRAFT_CHANGELOG=true` (or `shipping.draft_changelog` to `true`). If you published the config in 1.1.0, its `shipping.draft_changelog` line still defaults to `true`, so nothing changes for you until you edit it.

### From 1.0 to 1.1

No migration and no code changes. Two behaviours are new, both configurable:

- Shipping a request with no changelog entry can **draft one** for it (from 1.1.1, only with `FEEDBACK_DRAFT_CHANGELOG=true`). Drafts are never public, but they appear in Manage › Changelog.
- The notification's payload gains `icon` and `entry_id`. Existing keys are unchanged.

If you published the config, add the `shipping` block from the package's `config/feedback.php`; the defaults apply without it. If you published the views, `partials/manage-panel.blade.php` gained the "Draft a new changelog entry" hint (shown only while drafting is on).

## Contributing

Pull requests are welcome. Clone, `composer install`, then `composer check` runs code style (Pint), static analysis (PHPStan level 8) and the tests, exactly as CI does. See [CONTRIBUTING.md](CONTRIBUTING.md) and the [changelog](CHANGELOG.md).

The demo and screenshots are built from the package itself: `composer demo` writes the static demo into `build/`, and `demo/screenshots.sh` regenerates `art/`.

## Credits

Built by [François Bultez](https://github.com/francoisbultez) at [Valtry](https://valtry.co.uk/?utm_source=ruvelo&utm_medium=github&utm_campaign=laravel-feedback), the website security scanner, and everyone who [contributes](https://github.com/Ruvelo/laravel-feedback/graphs/contributors).

## License

MIT. See [LICENSE](LICENSE).
