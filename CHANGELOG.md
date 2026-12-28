# Changelog

All notable changes to this project are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the project uses
[Semantic Versioning](https://semver.org/).

## [Unreleased]

## [1.3.0] - 2026-12-28

### Added

- The pages can sit inside your own layout, in your colours, with no views to publish: `FEEDBACK_LAYOUT` and `FEEDBACK_SECTION` (or the shared `RUVELO_LAYOUT` and `RUVELO_SECTION`) name your layout and its section, `FEEDBACK_HEAD_SECTION` puts the styles and meta tags in your `<head>`, and the `--ruvelo-*` CSS variables carry your colours, font and radius. An admin page your layout fails to render falls back to the package's own page. The "What's new" widget takes the same accent, font and radius. Without them nothing changes, and a published config with `layout` set to a view name keeps its old behaviour.

### Changed

- `layout` in the config is now a block (`view`, `section`, `head_section`) instead of the `layout` and `section` keys; the old keys still work in a published config.
- The last unprefixed classes start with `fb-` (`fb-num`, `fb-is-pinned`, `fb-is-locked`, `fb-is-official`, `fb-is-voted`, `fb-is-new`), so your own styles for common names like `.num` or `.is-new` don't reach the pages or the widget. The package's own page also carries `ruvelo-feedback` on its `<body>`. Views you published keep working with the copy of `partials/styles.blade.php` published with them.

## [1.2.0] - 2026-12-26

### Fixed

- On PostgreSQL, board search and "Similar requests" were case-sensitive ("dark" didn't find "Dark mode"); they now use `ilike` there, matching SQLite, MySQL and MariaDB.
- On PostgreSQL, filtering the changelog (and the JSON API's changelog) by label failed, because `like` doesn't work on a `json` column. It now uses `whereJsonContains` on every database.

### Added

- Translations: every string on the public pages, the "What's new" widget, the flash messages and the status e-mails reads from `lang/en/feedback.php` (`__('feedback::feedback.…')`). Publish with `--tag=feedback-lang`. English output is unchanged. `<x-feedback::whats-new>`'s `label` defaults to the translated "What’s new".
- Content Security Policy: inline `<style>` and `<script>` tags carry the Vite nonce when one is set, and no view uses inline `onsubmit` or `onchange` handlers any more (`data-feedback-confirm`, `data-feedback-autosubmit`).
- Opt-in pruning of requests left waiting for approval: set `prune.after_days` and schedule `model:prune --model="Ruvelo\Feedback\Models\FeatureRequest"`. Off by default.
- CI: PHP 8.5, a weekly run, and the suite on MySQL 8.4, MariaDB 11 and PostgreSQL 17.

## [1.1.1] - 2026-12-03

### Changed

- Shipping a request no longer drafts a changelog entry unless you turn it on: `shipping.draft_changelog` (`FEEDBACK_DRAFT_CHANGELOG`) now defaults to `false`. Set it to `true` for 1.1.0's behaviour. Configs published in 1.1.0 keep `true` until edited. `Feedback::draftEntry()` still drafts on request.
- README: shorter and simpler. A Quick start, a short list of what you get, and each optional feature with how to switch it on; the detailed docs, the configuration reference and upgrading notes follow.

## [1.1.0] - 2026-12-03

### Added

- Shipping a request without a changelog entry drafts one: titled after the request, labelled (`shipping.label`, `new` by default), prefilled with what was asked and a link back with the vote count, and linked to the request. Configurable with `shipping.draft_changelog` (`FEEDBACK_DRAFT_CHANGELOG`); never while the changelog section is off. `Feedback::draftEntry()` does it on its own, and an `EntryDrafted` event fires.
- `shipping.notify` (`FEEDBACK_SHIPPED_NOTIFY`): voters hear "Shipped" as soon as it's marked (`shipped`, the default and the old behaviour) or once its changelog entry is published (`published`), with a link straight to the entry.
- `RequestStatusChanged` respects each person's preferences from ruvelo/laravel-inbox when the inbox is installed (register the type with `Inbox::preferences()`).
- The notification payload gains `icon` (🚀 for shipped) and `entry_id`, so the inbox shows an icon.
- The manage panel says when shipping will draft an entry, and the status flash says when one was drafted and when voters will hear.

## [1.0.0] - 2026-10-08

First release.

### Added

- A feedback board at `/feedback`: requests with a Markdown description, one vote per person (enforced by a unique index), categories, tags, filters by status, category and tag, search, and top, new and trending sorting. Pinned requests come first.
- "Similar requests" while typing a title, from the server or, without JavaScript, on the form page.
- Statuses (Under review, Planned, In progress, Shipped, Closed) with configurable labels and colours, custom statuses, and locked statuses that take no new votes.
- Status changes with public notes and a history on each request.
- Merging duplicates: votes and comments carry over, voters of both keep one vote, the duplicate's author becomes a voter, and its page redirects.
- Built-in threaded comments with Markdown and "Team" badges, or ruvelo/laravel-comments when installed (`comments.driver`).
- A public roadmap of planned, in-progress and shipped requests.
- A changelog with labels (New, Improved, Fixed), cover images, drafts, scheduling, linked requests, and RSS and Atom feeds.
- `<x-feedback::whats-new />`: an unread badge per user (last-seen time, or a cookie for guests) and a dropdown of recent entries; a plain link without JavaScript.
- `RequestStatusChanged` notifications for authors and voters through the `database` and `mail` channels, with `title`, `body` and `url` for ruvelo/laravel-inbox. The database channel is skipped while the app has no notifications table.
- An admin area behind the `feedback-manage` gate: optional approval queue, status changes, pinning, merging, editing, categories and tags, a changelog editor with live preview, and stats (votes per week, top requests).
- Gates with defaults: `feedback-manage`, `feedback-post`, `feedback-vote` and `feedback-comment`. Guests who try to write are sent to the `login` route, or get a 403 when there is none.
- Rate limits for requests, comments and votes, a honeypot field and length limits.
- Each section (board, roadmap, changelog) can be switched off; pages can render inside the host app's layout.
- PHP API: `Feedback::post()`, `vote()`, `unvote()`, `toggleVote()`, `comment()`, `changeStatus()`, `ship()`, `merge()`, `pin()`, `update()`, `approve()`, `delete()`, `publish()`, `saveEntry()`, `similar()`, `roadmap()`, `changelog()`, `unreadCount()`, `markSeen()`, `stats()` and more.
- Events for every change and typed exceptions extending `FeedbackException`.
- An optional JSON API (`FEEDBACK_API=true`): public reads, writes for signed-in users and managers.
- `FeatureRequest::factory()` and `Entry::factory()` for tests in host apps.
- Laravel Boost guidelines in `resources/boost/guidelines/core.blade.php`.
- Ruvelo house style UI: light and dark, scoped styles, themable through CSS variables.

[Unreleased]: https://github.com/Ruvelo/laravel-feedback/compare/v1.3.0...HEAD
[1.3.0]: https://github.com/Ruvelo/laravel-feedback/compare/v1.2.0...v1.3.0
[1.2.0]: https://github.com/Ruvelo/laravel-feedback/compare/v1.1.1...v1.2.0
[1.1.1]: https://github.com/Ruvelo/laravel-feedback/compare/v1.1.0...v1.1.1
[1.1.0]: https://github.com/Ruvelo/laravel-feedback/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/Ruvelo/laravel-feedback/releases/tag/v1.0.0
