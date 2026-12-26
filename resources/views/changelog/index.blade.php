@extends(\Ruvelo\Feedback\Feedback::layout())

@section('title', __('feedback::feedback.changelog.title'))
@section('section', 'changelog')
@section('description', __('feedback::feedback.changelog.description', ['name' => config('feedback.name')]))
@section('canonical', route('feedback.changelog'))
@if ($label) @section('robots', 'noindex') @endif

@section('feedback')
    <div class="fb-head">
        <div>
            <h1>{{ __('feedback::feedback.changelog.heading') }}</h1>
            <p class="fb-lede">{{ __('feedback::feedback.changelog.lede', ['name' => config('feedback.name')]) }}</p>
        </div>
        <div class="fb-feeds">
            <a class="fb-btn fb-btn--quiet fb-btn--small" href="{{ route('feedback.changelog.rss') }}">@include('feedback::partials.icon', ['name' => 'rss'])RSS</a>
            <a class="fb-btn fb-btn--quiet fb-btn--small" href="{{ route('feedback.changelog.atom') }}">Atom</a>
            @if ($canManage)
                <a class="fb-btn fb-btn--small" href="{{ route('feedback.manage.entries.create') }}">{{ __('feedback::feedback.changelog.write') }}</a>
            @endif
        </div>
    </div>

    <nav class="fb-seg" aria-label="{{ __('feedback::feedback.changelog.filter') }}" style="margin-bottom: 1.5rem">
        <a href="{{ route('feedback.changelog') }}" @if ($label === null) aria-current="true" @endif>{{ __('feedback::feedback.changelog.everything') }}</a>
        @foreach (\Ruvelo\Feedback\Support\Palette::changelogLabels() as $key => $text)
            <a href="{{ route('feedback.changelog', ['label' => $key]) }}" @if ($label === $key) aria-current="true" @endif>{{ $text }}</a>
        @endforeach
    </nav>

    @if ($drafts->isNotEmpty())
        <p class="fb-flash">{{ trans_choice('feedback::feedback.changelog.drafts', $drafts->count()) }}
            @foreach ($drafts as $draft)<a href="{{ route('feedback.manage.entries.edit', $draft) }}">{{ $draft->title }}</a>@if (! $loop->last), @endif @endforeach
        </p>
    @endif

    @if ($entries->isEmpty())
        <p class="fb-empty">{!! __('feedback::feedback.changelog.empty') !!}</p>
    @else
        <ol class="fb-log">
            @foreach ($entries as $entry)
                <li id="entry-{{ $entry->slug }}">
                    <div class="fb-log-date">
                        <time datetime="{{ $entry->published_at?->toIso8601String() }}">{{ $entry->published_at?->toFormattedDateString() }}</time>
                        @if ($since === null || ($entry->published_at && $entry->published_at->greaterThan($since)))
                            <span class="fb-new">{{ __('feedback::feedback.changelog.new') }}</span>
                        @endif
                    </div>
                    <article>
                        @include('feedback::partials.labels', ['entry' => $entry, 'link' => true])
                        <h2><a href="{{ $entry->url() }}">{{ $entry->title }}</a></h2>
                        @if ($entry->cover_url)
                            <img class="fb-cover" src="{{ $entry->cover_url }}" alt="" loading="lazy">
                        @endif
                        <div class="fb-prose">{!! $entry->html() !!}</div>
                        @include('feedback::partials.asked', ['entry' => $entry])
                    </article>
                </li>
            @endforeach
        </ol>
        {{ $entries->links() }}
    @endif
@endsection
