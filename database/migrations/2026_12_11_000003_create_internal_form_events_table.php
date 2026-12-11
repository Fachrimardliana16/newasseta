<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internal_form_events', function (Blueprint $table): void {
            $table->id();
            $table->string('form', 20);
            $table->string('event', 20);
            $table->string('ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('name')->nullable();
            $table->string('reference', 64)->nullable();
            $table->json('details')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['form', 'event', 'created_at']);
            $table->index(['created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internal_form_events');
    }
};
