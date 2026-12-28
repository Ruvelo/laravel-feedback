{{--
    Every page extends this. Without a layout of yours (FEEDBACK_LAYOUT or
    RUVELO_LAYOUT) the pages stand on their own; with one, they sit inside
    that layout's `section`, under your header, in your colours.
--}}
@if ($feedbackLayout = config('feedback.layout.view'))
    @if ($feedbackHead = config('feedback.layout.head_section'))
        @section($feedbackHead)
            {!! View::yieldContent($feedbackHead) !!}
            @include('feedback::partials.meta')
            @include('feedback::partials.styles', ['embedded' => true])
            @stack('feedback-head')
        @overwrite
    @else
        @push('feedback-head')
            @include('feedback::partials.meta')
        @endpush
    @endif
    {{-- The pages fill their own `feedback` section, so yours may be called `content` or anything else. --}}
    @section(config('feedback.layout.section', 'content'))
        <div class="ruvelo-feedback ruvelo-feedback--embedded fb">
            @unless ($feedbackHead)
                @include('feedback::partials.styles', ['embedded' => true])
            @endunless
            @include('feedback::partials.page')
        </div>
    @overwrite
@endif
@extends($feedbackLayout ?: 'feedback::standalone')
