@php($id = 'fb-comment-'.($parent?->id ?? 'new'))
<form class="fb-compose" method="post" action="{{ route('feedback.comments.store', $feature) }}">
    @csrf
    @if ($parent)
        <input type="hidden" name="parent_id" value="{{ $parent->id }}">
    @endif
    @if (config('feedback.honeypot'))
        <div class="fb-honey" aria-hidden="true"><input type="text" name="{{ config('feedback.honeypot') }}" tabindex="-1" autocomplete="off"></div>
    @endif
    @include('feedback::partials.avatar', ['name' => \Ruvelo\Feedback\Support\People::name(auth()->user() instanceof \Illuminate\Database\Eloquent\Model ? auth()->user() : null, __('feedback::feedback.comments.you'))])
    <div>
        <label class="fb-sr" for="{{ $id }}">{{ $parent ? __('feedback::feedback.comments.reply_to', ['name' => $parent->authorName()]) : __('feedback::feedback.comments.add') }}</label>
        <textarea id="{{ $id }}" name="body" required maxlength="{{ (int) config('feedback.max_length.comment', 5000) }}" placeholder="{{ $parent ? __('feedback::feedback.comments.reply_placeholder') : __('feedback::feedback.comments.placeholder') }}">{{ (string) old('parent_id') === (string) ($parent?->id ?? '') ? old('body') : '' }}</textarea>
        @if ((string) old('parent_id') === (string) ($parent?->id ?? ''))
            @error('body') <p class="fb-error">{{ $message }}</p> @enderror
        @endif
        <div class="fb-row">
            <span class="fb-hint" style="margin: 0">{{ __('feedback::feedback.comments.markdown') }}</span>
            <button type="submit" class="fb-btn--small">{{ $parent ? __('feedback::feedback.comments.post_reply') : __('feedback::feedback.comments.post') }}</button>
        </div>
    </div>
</form>
