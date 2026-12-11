<?php

namespace App\Models\Concerns;

use App\Support\AgendaAutoCreator;
use Illuminate\Database\Eloquent\Model;
use Throwable;

trait CreatesAgenda
{
    public static function bootCreatesAgenda(): void
    {
        static::created(function (Model $model): void {
            if (! auth()->check()) {
                return;
            }

            if (method_exists($model, 'shouldAutoCreateAgenda') && ! $model->shouldAutoCreateAgenda()) {
                return;
            }

            try {
                app(AgendaAutoCreator::class)->createFor($model);
            } catch (Throwable $exception) {
                // The operational record must still be saved even when the
                // automatic agenda entry cannot be created.
                report($exception);
            }
        });
    }
}
