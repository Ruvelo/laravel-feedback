<li class="fb-card {{ $feature->isPinned() ? 'fb-is-pinned' : '' }}" data-feedback-card data-id="{{ $feature->id }}" data-status="{{ $feature->status }}">
    @include('feedback::partials.vote', ['feature' => $feature, 'voted' => $feature->hasVoter(auth()->user() instanceof \Illuminate\Database\Eloquent\Model ? auth()->user() : null)])
    <div class="fb-card-body">
        <h2 class="fb-card-title"><a href="{{ $feature->url() }}">{{ $feature->title }}</a></h2>
        @if ($feature->body)
            <p class="fb-card-text">{{ $feature->excerpt(200) }}</p>
        @endif
        <div class="fb-meta">
            @include('feedback::partials.status', ['status' => $feature->status])
            @unless ($feature->isApproved())
                <span class="fb-chip fb-tone-warning">{{ __('feedback::feedback.request.waiting') }}</span>
            @endunless
            @if ($feature->isPinned())
                <span>@include('feedback::partials.icon', ['name' => 'pin']){{ __('feedback::feedback.request.pinned') }}</span>
            @endif
            @if ($feature->category)
                <span>{{ $feature->category->name }}</span>
            @endif
            @if (\Ruvelo\Feedback\Feedback::commentsDriver() !== null)
                <span>@include('feedback::partials.icon', ['name' => 'comment']){{ $feature->comments_count }}<span class="fb-sr"> {{ trans_choice('feedback::feedback.request.comments', $feature->comments_count) }}</span></span>
            @endif
        </div>
    </div>
</li>
