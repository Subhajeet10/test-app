<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    protected static function bootLogsActivity(): void
    {
        // Runs before every insert/update: stamp who made the change
        static::saving(function ($model) {
            if (Auth::check() && $model->isFillable('updated_by')) {
                $model->updated_by = Auth::id();
            }
        });

        static::created(fn ($model) => ActivityLog::record('created', $model));

        static::updated(function ($model) {
            // Ignore housekeeping columns so we only log real edits
            $ignore  = ['updated_at', 'updated_by', 'password', 'remember_token',
                        'customer_id', 'product_id', 'admin_id'];
            $changes = array_diff_key($model->getChanges(), array_flip($ignore));

            if ($changes) {
                ActivityLog::record('updated', $model, array_keys($changes));
            }
        });

        static::deleted(fn ($model) => ActivityLog::record('deleted', $model));
    }
}