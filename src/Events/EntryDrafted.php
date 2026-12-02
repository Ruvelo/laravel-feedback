<?php

declare(strict_types=1);

namespace Ruvelo\Feedback\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Ruvelo\Feedback\Models\Entry;
use Ruvelo\Feedback\Models\FeatureRequest;

/**
 * Shipping a request drafted a changelog entry for it (see the
 * `shipping.draft_changelog` config). The entry is a draft, linked to the
 * request; EntrySaved fired for it too.
 */
class EntryDrafted
{
    use Dispatchable;

    public function __construct(
        public readonly Entry $entry,
        public readonly FeatureRequest $request,
    ) {}
}
