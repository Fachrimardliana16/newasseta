<?php

namespace App\Observers;

use App\Support\AdminActivity;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Records every model deletion in the activity log. Models that already use
 * Spatie's LogsActivity trait record their own "deleted" event.
 */
class DeletionAuditObserver
{
    public function deleting(Model $model): void
    {
        if (! auth()->check()) {
            return;
        }

        if (in_array(LogsActivity::class, class_uses_recursive($model), true)) {
            return;
        }

        AdminActivity::log(
            'deleted',
            class_basename($model).' dihapus',
            $model,
            ['attributes' => $model->getAttributes()],
        );
    }
}
