@extends(\Ruvelo\Feedback\Feedback::layout())

@section('title', $entry->title)
@section('section', 'changelog')
@section('description', $entry->excerpt(160))
@section('canonical', $entry->url())
@unless ($entry->isPublished()) @section('robots', 'noindex') @endunless
@if ($entry->cover_url)
    @push('feedback-head')
        <meta property="og:image" content="{{ $entry->cover_url }}">
    @endpush
@endif

@section('feedback')
    <ol class="fb-crumbs" aria-label="{{ __('feedback::feedback.nav.breadcrumbs') }}">
        <li><a href="{{ route('feedback.changelog') }}">{{ __('feedback::feedback.changelog.title') }}</a></li>
        <li aria-current="page">{{ \Illuminate\Support\Str::limit($entry->title, 60) }}</li>
    </ol>

    <article style="max-width: 46rem">
        @unless ($entry->isPublished())
            <p class="fb-flash">{{ $entry->isScheduled() ? __('feedback::feedback.changelog.scheduled', ['date' => $entry->published_at?->toDayDateTimeString()]) : __('feedback::feedback.changelog.draft') }} {{ __('feedback::feedback.changelog.managers_only') }} <a href="{{ route('feedback.manage.entries.edit', $entry) }}">{{ __('feedback::feedback.changelog.edit_it') }}</a></p>
        @endunless
        @include('feedback::partials.labels', ['entry' => $entry, 'link' => true])
        <h1 style="font-size: clamp(1.6rem, 3.4vw, 2.25rem); letter-spacing: -.035em; margin: 0 0 .5rem">{{ $entry->title }}</h1>
        <p class="fb-byline" style="margin: 0 0 1.75rem">
            @if ($entry->published_at)<time datetime="{{ $entry->published_at->toIso8601String() }}">{{ $entry->published_at->toFormattedDateString() }}</time> · @endif
            {{ $entry->authorName() }}
            @if ($canManage) · <a href="{{ route('feedback.manage.entries.edit', $entry) }}">{{ __('feedback::feedback.changelog.edit') }}</a>@endif
        </p>
        @if ($entry->cover_url)
            <img class="fb-cover" src="{{ $entry->cover_url }}" alt="">
        @endif
        <div class="fb-prose">{!! $entry->html() !!}</div>
        @include('feedback::partials.asked', ['entry' => $entry])

        <nav class="fb-pager" aria-label="{{ __('feedback::feedback.changelog.more') }}">
            @if ($older)
                <a href="{{ $older->url() }}" rel="prev"><small>{{ __('feedback::feedback.changelog.older') }}</small>{{ $older->title }}</a>
            @endif
            @if ($newer)
                <a href="{{ $newer->url() }}" rel="next"><small>{{ __('feedback::feedback.changelog.newer') }}</small>{{ $newer->title }}</a>
            @endif
        </nav>
    </article>
@endsection
