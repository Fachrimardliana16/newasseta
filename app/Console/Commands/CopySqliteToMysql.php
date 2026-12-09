<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CopySqliteToMysql extends Command
{
    protected $signature = 'db:copy-sqlite
                            {--source= : Path file SQLite sumber}
                            {--force : Lewati konfirmasi}';

    protected $description = 'Salin seluruh data dari database SQLite ke database MySQL yang sudah dimigrasikan';

    public function handle(): int
    {
        $sourcePath = $this->option('source') ?: database_path('database.sqlite');

        if (! is_file($sourcePath)) {
            $this->error('File SQLite tidak ditemukan: '.$sourcePath);

            return self::FAILURE;
        }

        $targetName = DB::getDefaultConnection();
        $target = DB::connection($targetName);

        if ($target->getDriverName() !== 'mysql') {
            $this->error('Koneksi default bukan MySQL. Ubah .env terlebih dahulu.');

            return self::FAILURE;
        }

        if (! $this->option('force') && ! $this->confirm(
            'Semua data di database MySQL "'.$target->getDatabaseName().'" akan diganti dengan data dari '.$sourcePath.'. Lanjutkan?'
        )) {
            return self::FAILURE;
        }

        config(['database.connections.sqlite_source' => [
            'driver' => 'sqlite',
            'database' => $sourcePath,
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]]);

        $source = DB::connection('sqlite_source');
        $schema = Schema::connection($targetName);

        $tables = collect($source->select("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name"))
            ->pluck('name')
            ->reject(fn (string $table): bool => $table === 'migrations')
            ->values();

        $this->info('Sumber : '.$sourcePath);
        $this->info('Target : '.$target->getDatabaseName().' ('.$target->getDriverName().')');
        $this->newLine();

        $target->statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            foreach ($tables as $table) {
                if (! $schema->hasTable($table)) {
                    $this->warn('Dilewati (tabel tidak ada di MySQL): '.$table);

                    continue;
                }

                $columnRows = $target->select(
                    'SELECT COLUMN_NAME as name, DATA_TYPE as type
                     FROM information_schema.columns
                     WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?
                     ORDER BY ORDINAL_POSITION',
                    [$target->getDatabaseName(), $table],
                );

                if ($columnRows === []) {
                    $this->warn('Dilewati (kolom tidak ditemukan): '.$table);

                    continue;
                }

                $columns = array_map(fn (object $column): string => $column->name, $columnRows);
                $types = [];

                foreach ($columnRows as $column) {
                    $types[$column->name] = strtolower((string) $column->type);
                }

                $target->table($table)->delete();

                $rows = $source->table($table)->get();

                if ($rows->isEmpty()) {
                    $this->line($table.': 0');

                    continue;
                }

                $insert = [];

                foreach ($rows as $row) {
                    $data = [];

                    foreach ($columns as $column) {
                        if (! property_exists($row, $column)) {
                            continue;
                        }

                        $value = $row->{$column};
                        $type = $types[$column] ?? null;

                        if (in_array($type, ['date', 'datetime', 'timestamp'], true)) {
                            if ($value === '' || $value === null || str_starts_with((string) $value, '0000-00-00')) {
                                $value = null;
                            } elseif ($type === 'date' && is_string($value)) {
                                $value = substr($value, 0, 10);
                            }
                        } elseif ($type === 'json' && $value === '') {
                            $value = null;
                        }

                        $data[$column] = $value;
                    }

                    $insert[] = $data;
                }

                foreach (array_chunk($insert, 500) as $chunk) {
                    $target->table($table)->insert($chunk);
                }

                $this->line($table.': '.count($insert));
            }
        } catch (Throwable $exception) {
            $this->error('Gagal menyalin data: '.$exception->getMessage());

            return self::FAILURE;
        } finally {
            $target->statement('SET FOREIGN_KEY_CHECKS=1');
        }

        $this->newLine();
        $this->info('Selesai. Tabel migrations tidak disalin karena sudah dibuat oleh php artisan migrate.');
        $this->info('Lanjutkan dengan: php artisan permission:cache-reset && php artisan optimize:clear');

        return self::SUCCESS;
    }
}
