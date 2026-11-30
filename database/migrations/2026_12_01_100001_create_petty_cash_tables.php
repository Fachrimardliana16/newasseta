<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('petty_cash_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('petty_cash_deposits', function (Blueprint $table) {
            $table->id();
            $table->string('deposit_number')->unique();
            $table->date('date')->index();
            $table->decimal('amount', 15, 2);
            $table->text('description')->nullable();
            $table->string('receipt')->nullable();
            $table->uuid('user_id');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
        });

        Schema::create('petty_cash_expenses', function (Blueprint $table) {
            $table->id();
            $table->string('expense_number')->unique();
            $table->date('date')->index();
            $table->foreignId('category_id')->constrained('petty_cash_categories')->restrictOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('recipient');
            $table->text('description');
            $table->string('receipt')->nullable();
            $table->string('request_document')->nullable();
            $table->uuid('user_id');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            $table->index(['category_id', 'date']);
        });

        Schema::create('deleted_petty_cash_expenses', function (Blueprint $table) {
            $table->id();
            $table->string('original_id');
            $table->string('expense_number')->nullable();
            $table->date('date');
            $table->foreignId('category_id')->constrained('petty_cash_categories')->restrictOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('recipient');
            $table->text('description');
            $table->string('receipt')->nullable();
            $table->string('request_document')->nullable();
            $table->uuid('user_id');
            $table->uuid('deleted_by');
            $table->text('deletion_reason')->nullable();
            $table->timestamp('deleted_at');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('deleted_by')->references('id')->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deleted_petty_cash_expenses');
        Schema::dropIfExists('petty_cash_expenses');
        Schema::dropIfExists('petty_cash_deposits');
        Schema::dropIfExists('petty_cash_categories');
    }
};
