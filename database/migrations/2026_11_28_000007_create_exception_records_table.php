<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exception_records', function (Blueprint $table) {
            $table->id();
            $table->string('type', 255);
            $table->string('code', 50)->nullable();
            $table->longText('message');
            $table->string('file', 255)->nullable();
            $table->integer('line')->nullable();
            $table->text('trace')->nullable();
            $table->string('method', 20)->nullable();
            $table->string('path', 255)->nullable();
            $table->text('query')->nullable();
            $table->text('body')->nullable();
            $table->text('cookies')->nullable();
            $table->text('headers')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exception_records');
    }
};
