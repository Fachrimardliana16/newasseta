<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('petty_cash_expenses', function (Blueprint $table) {
            $table->string('status', 16)->default('selesai')->after('date');
            $table->uuid('verified_by')->nullable()->after('status');
            $table->timestamp('verified_at')->nullable()->after('verified_by');
            $table->text('verification_note')->nullable()->after('verified_at');
            $table->string('spj_receipt')->nullable()->after('verification_note');
            $table->string('spj_request_document')->nullable()->after('spj_receipt');

            $table->index(['status', 'date']);
            $table->foreign('verified_by')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('deleted_petty_cash_expenses', function (Blueprint $table) {
            $table->string('status', 16)->nullable()->after('date');
            $table->timestamp('verified_at')->nullable()->after('status');
            $table->string('spj_receipt')->nullable()->after('verified_at');
            $table->string('spj_request_document')->nullable()->after('spj_receipt');
        });
    }

    public function down(): void
    {
        Schema::table('petty_cash_expenses', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropIndex(['status', 'date']);
            $table->dropColumn(['status', 'verified_by', 'verified_at', 'verification_note', 'spj_receipt', 'spj_request_document']);
        });

        Schema::table('deleted_petty_cash_expenses', function (Blueprint $table) {
            $table->dropColumn(['status', 'verified_at', 'spj_receipt', 'spj_request_document']);
        });
    }
};
