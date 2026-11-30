<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuel_vehicle_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('fuel_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('desc')->nullable();
            $table->decimal('max_deposit', 15, 2)->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('fuels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fuel_type_id')->constrained('fuel_types')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('name')->unique();
            $table->decimal('price', 15, 2)->nullable()->index();
            $table->string('unit')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('fuel_vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('license_plate')->unique();
            $table->string('owner');
            $table->foreignId('vehicle_type_id')->constrained('fuel_vehicle_types')->restrictOnDelete();
            $table->foreignId('fuel_type_id')->nullable()->constrained('fuel_types')->nullOnDelete();
            $table->string('vehicle_model')->nullable();
            $table->string('brand')->nullable();
            $table->string('detail')->nullable();
            $table->string('ownership_type')->default('Inventaris');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('fuel_balances', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->foreignId('fuel_type_id')->constrained('fuel_types')->restrictOnDelete();
            $table->date('date')->index();
            $table->decimal('deposit_amount', 15, 2);
            $table->decimal('remaining_balance', 15, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            $table->index(['fuel_type_id', 'date']);
        });

        Schema::create('fuel_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->string('transaction_number')->nullable()->unique();
            $table->foreignId('fuel_vehicle_id')->constrained('fuel_vehicles')->restrictOnDelete();
            $table->foreignId('fuel_vehicle_type_id')->constrained('fuel_vehicle_types')->restrictOnDelete();
            $table->string('license_plate');
            $table->string('owner');
            $table->date('usage_date')->index();
            $table->foreignId('fuel_id')->constrained('fuels')->restrictOnDelete();
            $table->foreignId('fuel_type_id')->constrained('fuel_types')->restrictOnDelete();
            $table->decimal('amount', 15, 2);
            $table->decimal('volume', 12, 2);
            $table->text('usage_description');
            $table->string('fuel_receipt')->nullable();
            $table->string('invoice')->nullable();
            $table->foreignId('balance_id')->constrained('fuel_balances')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            $table->index(['fuel_type_id', 'usage_date']);
        });

        Schema::create('deleted_fuel_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('original_id');
            $table->string('transaction_number')->nullable();
            $table->uuid('user_id');
            $table->foreignId('fuel_vehicle_id')->constrained('fuel_vehicles')->restrictOnDelete();
            $table->foreignId('fuel_vehicle_type_id')->constrained('fuel_vehicle_types')->restrictOnDelete();
            $table->string('license_plate');
            $table->string('owner');
            $table->date('usage_date');
            $table->foreignId('fuel_id')->constrained('fuels')->restrictOnDelete();
            $table->foreignId('fuel_type_id')->constrained('fuel_types')->restrictOnDelete();
            $table->decimal('amount', 15, 2);
            $table->decimal('volume', 12, 2);
            $table->text('usage_description');
            $table->string('fuel_receipt')->nullable();
            $table->string('invoice')->nullable();
            $table->foreignId('balance_id')->constrained('fuel_balances')->restrictOnDelete();
            $table->uuid('deleted_by');
            $table->text('deletion_reason')->nullable();
            $table->timestamp('deleted_at');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('deleted_by')->references('id')->on('users')->restrictOnDelete();
        });

        Schema::create('fuel_company_settings', function (Blueprint $table) {
            $table->id();
            $table->string('government_name')->nullable();
            $table->string('company_type')->nullable();
            $table->string('company_name');
            $table->string('company_logo')->nullable();
            $table->string('street_address')->nullable();
            $table->string('village')->nullable();
            $table->string('district')->nullable();
            $table->string('regency')->nullable();
            $table->string('province')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('twitter')->nullable();
            $table->string('youtube')->nullable();
            $table->string('linkedin')->nullable();
            $table->text('description')->nullable();
            $table->string('tax_number')->nullable();
            $table->timestamps();
        });

        Schema::create('fuel_signatures', function (Blueprint $table) {
            $table->id();
            $table->string('position');
            $table->string('title');
            $table->string('name');
            $table->string('nip')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('show_stamp')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deleted_fuel_transactions');
        Schema::dropIfExists('fuel_transactions');
        Schema::dropIfExists('fuel_balances');
        Schema::dropIfExists('fuel_signatures');
        Schema::dropIfExists('fuel_company_settings');
        Schema::dropIfExists('fuel_vehicles');
        Schema::dropIfExists('fuels');
        Schema::dropIfExists('fuel_types');
        Schema::dropIfExists('fuel_vehicle_types');
    }
};
