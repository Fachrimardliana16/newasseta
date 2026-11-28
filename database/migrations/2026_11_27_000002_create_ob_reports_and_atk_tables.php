<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ob_work_reports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('report_date');
            $table->string('officer_name');
            $table->string('location');
            $table->string('task');
            $table->text('description')->nullable();
            $table->string('status')->default('pending');
            $table->string('photo')->nullable();
            $table->uuid('users_id')->nullable();
            $table->timestamps();

            $table->foreign('users_id')->references('id')->on('users')->nullOnDelete();
            $table->index('report_date');
            $table->index('status');
        });

        Schema::create('atk_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('unit')->default('pcs');
            $table->integer('stock')->default(0);
            $table->integer('min_stock')->default(0);
            $table->decimal('price', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->uuid('users_id')->nullable();
            $table->timestamps();

            $table->foreign('users_id')->references('id')->on('users')->nullOnDelete();
            $table->index('name');
        });

        Schema::create('atk_stock_movements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('atk_item_id');
            $table->string('type', 3);
            $table->integer('quantity');
            $table->date('movement_date');
            $table->text('notes')->nullable();
            $table->uuid('users_id')->nullable();
            $table->timestamps();

            $table->foreign('atk_item_id')->references('id')->on('atk_items')->cascadeOnDelete();
            $table->foreign('users_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['atk_item_id', 'movement_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atk_stock_movements');
        Schema::dropIfExists('atk_items');
        Schema::dropIfExists('ob_work_reports');
    }
};
