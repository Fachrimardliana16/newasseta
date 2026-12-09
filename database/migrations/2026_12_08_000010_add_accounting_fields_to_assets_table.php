<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('account_number')->nullable()->after('book_value_expiry');
            $table->date('accounting_transaction_date')->nullable()->after('account_number');
            $table->string('accounting_proof')->nullable()->after('accounting_transaction_date');
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn([
                'account_number',
                'accounting_transaction_date',
                'accounting_proof',
            ]);
        });
    }
};
