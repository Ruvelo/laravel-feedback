{{-- The colour classes for statuses and labels (.fb-tone-*), scoped to $scope. --}}
    {{ $scope }} .fb-tone-accent { --fb-tone: var(--feedback-accent-ink); --fb-tone-soft: var(--feedback-accent-soft); --fb-tone-dot: var(--feedback-accent); }
    {{ $scope }} .fb-tone-lilac { --fb-tone: var(--feedback-lilac); --fb-tone-soft: var(--feedback-lilac-soft); --fb-tone-dot: var(--feedback-accent-2); }
    {{ $scope }} .fb-tone-success { --fb-tone: var(--feedback-success); --fb-tone-soft: var(--feedback-success-soft); --fb-tone-dot: var(--feedback-success); }
    {{ $scope }} .fb-tone-warning { --fb-tone: var(--feedback-warning); --fb-tone-soft: var(--feedback-warning-soft); --fb-tone-dot: var(--feedback-warning); }
    {{ $scope }} .fb-tone-danger { --fb-tone: var(--feedback-danger-ink); --fb-tone-soft: var(--feedback-danger-soft); --fb-tone-dot: var(--feedback-danger); }
    {{ $scope }} .fb-tone-neutral { --fb-tone: var(--feedback-text-2); --fb-tone-soft: var(--feedback-muted); --fb-tone-dot: var(--feedback-text-3); }
    {{ $scope }} .fb-tone-custom { --fb-tone-soft: color-mix(in srgb, var(--fb-tone) 14%, transparent); --fb-tone-dot: var(--fb-tone); }
