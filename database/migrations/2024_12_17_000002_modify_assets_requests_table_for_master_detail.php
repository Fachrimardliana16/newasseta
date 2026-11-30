<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            $this->rebuildForSqlite();

            return;
        }

        Schema::table('assets_requests', function (Blueprint $table) {
            // Hapus kolom item-specific (pindah ke asset_request_items)
            $table->dropForeign(['category_id']);
            $table->dropColumn([
                'asset_name',
                'category_id',
                'quantity',
                'purpose',
            ]);

            // Hapus kolom location yang dipindah ke items
            if (Schema::hasColumn('assets_requests', 'employee_id')) {
                $table->dropForeign(['employee_id']);
                $table->dropColumn('employee_id');
            }
            if (Schema::hasColumn('assets_requests', 'location_id')) {
                $table->dropForeign(['location_id']);
                $table->dropColumn('location_id');
            }
            if (Schema::hasColumn('assets_requests', 'sub_location_id')) {
                $table->dropForeign(['sub_location_id']);
                $table->dropColumn('sub_location_id');
            }

            // Tambah kolom summary
            $table->integer('total_items')->default(0)->after('date'); // jumlah jenis barang
            $table->integer('total_quantity')->default(0)->after('total_items'); // total unit
            $table->uuid('department_id')->nullable()->after('total_quantity'); // department pemohon
            $table->uuid('requested_by')->nullable()->after('department_id'); // user pemohon

            // Foreign keys untuk kolom baru
            $table->foreign('department_id')->references('id')->on('master_departments')->onDelete('set null');
            $table->foreign('requested_by')->references('id')->on('employees')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            // SQLite requires a full table rebuild for this historical rollback.
            // Fresh installations should use migrate:fresh instead of rolling back
            // this single migration.
            return;
        }

        Schema::table('assets_requests', function (Blueprint $table) {
            // Kembalikan kolom yang dihapus
            $table->string('asset_name')->nullable();
            $table->uuid('category_id')->nullable();
            $table->integer('quantity')->nullable();
            $table->string('purpose')->nullable();
            $table->uuid('employee_id')->nullable();
            $table->uuid('location_id')->nullable();
            $table->uuid('sub_location_id')->nullable();

            // Kembalikan foreign keys
            $table->foreign('category_id')->references('id')->on('master_assets_category');
            $table->foreign('employee_id')->references('id')->on('employees');
            $table->foreign('location_id')->references('id')->on('master_assets_locations');
            $table->foreign('sub_location_id')->references('id')->on('master_assets_sub_locations');

            // Hapus kolom summary
            $table->dropForeign(['department_id']);
            $table->dropForeign(['requested_by']);
            $table->dropColumn([
                'total_items',
                'total_quantity',
                'department_id',
                'requested_by'
            ]);
        });
    }

    /**
     * SQLite cannot drop foreign keys in-place, so rebuild the table with the
     * final shape and copy the rows that already exist.
     */
    private function rebuildForSqlite(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('assets_requests_sqlite_tmp');

        Schema::create('assets_requests_sqlite_tmp', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('document_number');
            $table->date('date');
            $table->integer('total_items')->default(0);
            $table->integer('total_quantity')->default(0);
            $table->uuid('department_id')->nullable();
            $table->uuid('requested_by')->nullable();
            $table->text('desc')->nullable();
            $table->boolean('status_request')->default(false);
            $table->boolean('kepala_sub_bagian')->default(false);
            $table->boolean('kepala_bagian_umum')->default(false);
            $table->boolean('kepala_bagian_keuangan')->default(false);
            $table->boolean('direktur_umum')->default(false);
            $table->boolean('direktur_utama')->default(false);
            $table->string('purchase_status')->default('pending');
            $table->date('purchase_date')->nullable();
            $table->text('purchase_notes')->nullable();
            $table->string('docs');
            $table->uuid('users_id');
            $table->timestamps();

            $table->foreign('department_id')->references('id')->on('master_departments')->onDelete('set null');
            $table->foreign('requested_by')->references('id')->on('employees')->onDelete('set null');
            $table->foreign('users_id')->references('id')->on('users')->onDelete('cascade');
        });

        foreach (DB::table('assets_requests')->get() as $row) {
            DB::table('assets_requests_sqlite_tmp')->insert([
                'id' => $row->id,
                'document_number' => $row->document_number,
                'date' => $row->date,
                'total_items' => 1,
                'total_quantity' => (int) ($row->quantity ?? 0),
                'department_id' => null,
                'requested_by' => null,
                'desc' => $row->desc,
                'status_request' => (bool) $row->status_request,
                'kepala_sub_bagian' => (bool) $row->kepala_sub_bagian,
                'kepala_bagian_umum' => (bool) $row->kepala_bagian_umum,
                'kepala_bagian_keuangan' => (bool) $row->kepala_bagian_keuangan,
                'direktur_umum' => (bool) $row->direktur_umum,
                'direktur_utama' => (bool) $row->direktur_utama,
                'purchase_status' => $row->purchase_status ?? 'pending',
                'purchase_date' => $row->purchase_date ?? null,
                'purchase_notes' => $row->purchase_notes ?? null,
                'docs' => $row->docs,
                'users_id' => $row->users_id,
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ]);
        }

        Schema::drop('assets_requests');
        Schema::rename('assets_requests_sqlite_tmp', 'assets_requests');
        Schema::enableForeignKeyConstraints();
    }
};
