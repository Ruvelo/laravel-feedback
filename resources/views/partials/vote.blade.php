{{-- The vote button: a form for signed-in people, a sign-in link for guests, a plain count when voting is closed. --}}
@php
    $big = ! empty($big);
    $count = number_format($feature->votes_count);
    $user = auth()->user();
    $canVote = Route::has('feedback.requests.vote');
    $votes = trans_choice('feedback::feedback.vote.count', $feature->votes_count, ['count' => $count]);
@endphp
@if ($feature->isLocked() || ! $canVote)
    <span class="fb-vote-btn fb-is-locked {{ $big ? 'fb-vote-btn--big' : '' }}" role="img" aria-label="{{ $feature->isLocked() ? __('feedback::feedback.vote.closed', ['votes' => $votes]) : $votes }}">@include('feedback::partials.icon', ['name' => 'up'])<span>{{ $count }}</span></span>
@elseif ($user === null)
    @if (Route::has('login'))
        <a class="fb-vote-btn {{ $big ? 'fb-vote-btn--big' : '' }}" href="{{ route('login') }}" aria-label="{{ __('feedback::feedback.vote.sign_in_so_far', ['votes' => $votes]) }}">@include('feedback::partials.icon', ['name' => 'up'])<span>{{ $count }}</span></a>
    @else
        <span class="fb-vote-btn fb-is-locked {{ $big ? 'fb-vote-btn--big' : '' }}" role="img" title="{{ __('feedback::feedback.vote.sign_in') }}" aria-label="{{ __('feedback::feedback.vote.sign_in_after', ['votes' => $votes]) }}">@include('feedback::partials.icon', ['name' => 'up'])<span>{{ $count }}</span></span>
    @endif
@else
    <form class="fb-vote" method="post" action="{{ route('feedback.requests.vote', $feature) }}" data-feedback-vote data-feedback-title="{{ $feature->title }}">
        @csrf
        <input type="hidden" name="vote" value="{{ $voted ? 0 : 1 }}">
        <button type="submit" class="fb-vote-btn {{ $big ? 'fb-vote-btn--big' : '' }}" aria-pressed="{{ $voted ? 'true' : 'false' }}"
            aria-label="{{ __($voted ? 'feedback::feedback.vote.remove' : 'feedback::feedback.vote.add', ['title' => $feature->title, 'votes' => $votes]) }}">@include('feedback::partials.icon', ['name' => 'up'])<span data-feedback-count>{{ $count }}</span></button>
    </form>
@endif
