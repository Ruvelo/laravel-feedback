@extends(\Ruvelo\Feedback\Feedback::layout())

@section('title', __('feedback::feedback.create.title'))
@section('section', 'board')
@section('robots', 'noindex')

@section('feedback')
    <ol class="fb-crumbs" aria-label="{{ __('feedback::feedback.nav.breadcrumbs') }}">
        <li><a href="{{ route('feedback.home') }}">{{ __('feedback::feedback.nav.feedback') }}</a></li>
        <li aria-current="page">{{ __('feedback::feedback.create.title') }}</li>
    </ol>

    <div class="fb-cols">
        <div>
            <div class="fb-head" style="margin-bottom: .5rem">
                <h1>{{ __('feedback::feedback.create.title') }}</h1>
            </div>

            <form method="post" action="{{ route('feedback.requests.store') }}" data-feedback-create>
                @csrf
                @if (config('feedback.honeypot'))
                    <div class="fb-honey" aria-hidden="true">
                        <label for="fb-{{ config('feedback.honeypot') }}">{{ __('feedback::feedback.create.honeypot') }}</label>
                        <input id="fb-{{ config('feedback.honeypot') }}" type="text" name="{{ config('feedback.honeypot') }}" tabindex="-1" autocomplete="off">
                    </div>
                @endif

                <label for="fb-title">{{ __('feedback::feedback.create.field_title') }}</label>
                <input id="fb-title" type="text" name="title" value="{{ old('title', $title) }}" required minlength="3" maxlength="{{ (int) config('feedback.max_length.title', 160) }}"
                    placeholder="{{ __('feedback::feedback.create.title_placeholder') }}" autocomplete="off" autofocus
                    aria-describedby="fb-similar" data-feedback-similar="{{ route('feedback.similar') }}">
                @error('title') <p class="fb-error">{{ $message }}</p> @enderror

                <section class="fb-similar" id="fb-similar" aria-live="polite" @if ($similar->isEmpty()) hidden @endif data-feedback-similar-list>
                    <h2>{{ __('feedback::feedback.create.similar') }}</h2>
                    <ul>
                        @foreach ($similar as $match)
                            <li><a href="{{ $match->url() }}"><span class="fb-similar-votes">{{ $match->votes_count }}</span><span class="fb-similar-title">{{ $match->title }}</span>@include('feedback::partials.status', ['status' => $match->status])</a></li>
                        @endforeach
                    </ul>
                </section>

                <label for="fb-body">{{ __('feedback::feedback.create.details') }} <span class="fb-muted">{{ __('feedback::feedback.create.optional') }}</span></label>
                <textarea id="fb-body" name="body" maxlength="{{ (int) config('feedback.max_length.body', 10000) }}" placeholder="{{ __('feedback::feedback.create.details_placeholder') }}">{{ old('body') }}</textarea>
                <p class="fb-hint">{{ __('feedback::feedback.create.markdown') }}</p>
                @error('body') <p class="fb-error">{{ $message }}</p> @enderror

                @if ($categories->isNotEmpty())
                    <label for="fb-category">{{ __('feedback::feedback.create.category') }}</label>
                    <select id="fb-category" name="category">
                        <option value="">{{ __('feedback::feedback.create.not_sure') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category') === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category') <p class="fb-error">{{ $message }}</p> @enderror
                @endif

                <div class="fb-row">
                    <button type="submit">{{ __('feedback::feedback.create.post') }}</button>
                    <a class="fb-btn fb-btn--quiet" href="{{ route('feedback.home') }}">{{ __('feedback::feedback.create.cancel') }}</a>
                </div>
            </form>
        </div>

        <aside class="fb-side">
            <div class="fb-panel fb-panel--soft">
                <h3>{{ __('feedback::feedback.create.good_title') }}</h3>
                <p>{{ __('feedback::feedback.create.good') }}</p>
            </div>
            <div class="fb-panel">
                <h3>{{ __('feedback::feedback.create.next_title') }}</h3>
                <p>{{ __('feedback::feedback.create.next') }}</p>
            </div>
        </aside>
    </div>
@endsection
