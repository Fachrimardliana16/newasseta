<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

final class AdminActivity
{
    /**
     * Record an explicit administrative audit event.
     *
     * @param  array<string, mixed>  $properties
     */
    public static function log(string $event, string $description, ?Model $subject = null, array $properties = []): void
    {
        $logger = activity('admin')
            ->causedBy(auth()->user())
            ->event($event)
            ->withProperties($properties);

        if ($subject !== null) {
            $logger->performedOn($subject);
        }

        $logger->log($description);
    }
}
