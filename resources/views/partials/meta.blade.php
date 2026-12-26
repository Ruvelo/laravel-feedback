@hasSection('description')
    <meta name="description" content="@yield('description')">
@endif
@hasSection('canonical')
    <link rel="canonical" href="@yield('canonical')">
@endif
@hasSection('robots')
    <meta name="robots" content="@yield('robots')">
@endif
@if (\Ruvelo\Feedback\Feedback::enabled('changelog') && Route::has('feedback.changelog.atom'))
    <link rel="alternate" type="application/atom+xml" title="{{ __('feedback::feedback.nav.feed_title', ['name' => config('feedback.name')]) }}" href="{{ route('feedback.changelog.atom') }}">
@endif
