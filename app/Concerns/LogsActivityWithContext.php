<?php

namespace App\Concerns;

use Spatie\Activitylog\Contracts\Activity;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

trait LogsActivityWithContext
{
    use LogsActivity;

    public function beforeActivityLogged(Activity $activity, string $eventName): void
    {
        $activity->properties = $activity->properties->merge([
            'ip'         => request()->ip() ?? 'Unknown',
            'user_agent' => request()->userAgent() ?? 'Unknown',
        ]);
    }
}
