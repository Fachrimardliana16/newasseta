<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('ob_work_reports')
            ->whereNotNull('photo')
            ->orderBy('id')
            ->chunk(100, function ($reports): void {
                foreach ($reports as $report) {
                    $path = $report->photo;

                    if (! is_string($path) || $path === '') {
                        continue;
                    }

                    if (! Storage::disk('local')->exists($path) && Storage::disk('public')->exists($path)) {
                        $stream = Storage::disk('public')->readStream($path);

                        if ($stream !== false) {
                            Storage::disk('local')->writeStream($path, $stream);

                            if (is_resource($stream)) {
                                fclose($stream);
                            }
                        }
                    }

                    if (Storage::disk('local')->exists($path)) {
                        Storage::disk('public')->delete($path);
                    }
                }
            });
    }

    public function down(): void
    {
        // Files intentionally stay private; restoring public URLs would undo the hardening.
    }
};
