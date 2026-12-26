<?php

use App\Models\AtkStockMovement;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $relatedType = (new AtkStockMovement())->getMorphClass();

        $agendaIds = DB::table('agendas')
            ->where('related_type', $relatedType)
            ->pluck('id');

        if ($agendaIds->isNotEmpty()) {
            DB::table('agenda_user')->whereIn('agenda_id', $agendaIds)->delete();
            DB::table('agendas')->whereIn('id', $agendaIds)->delete();
        }
    }

    public function down(): void
    {
        // Removed agenda entries are intentionally not restored.
    }
};
