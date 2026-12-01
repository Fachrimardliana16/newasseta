<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('code', 16)->unique();
            $table->string('report');
            $table->string('reference')->nullable();
            $table->string('issued_by')->nullable();
            $table->timestamp('issued_at');
            $table->timestamps();

            $table->index('issued_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_verifications');
    }
};
