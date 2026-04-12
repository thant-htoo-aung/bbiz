<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function fkName(string $table): ?string
    {
        $db = DB::getDatabaseName();
        $rows = DB::select(
            "SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = 'company_id' AND REFERENCED_TABLE_NAME IS NOT NULL LIMIT 1",
            [$db, $table]
        );

        if (count($rows) === 0) {
            return null;
        }

        return $rows[0]->CONSTRAINT_NAME ?? null;
    }

    public function up(): void
    {
        $tables = ['gates', 'cars', 'drivers', 'customers', 'items', 'invoices', 'trackings', 'tracking_items'];

        foreach ($tables as $table) {
            if (! Schema::hasColumn($table, 'company_id')) {
                continue;
            }

            $fk = $this->fkName($table);
            if ($fk) {
                Schema::table($table, function (Blueprint $blueprint) use ($fk) {
                    $blueprint->dropForeign($fk);
                });
            }

            DB::statement("ALTER TABLE {$table} MODIFY company_id BIGINT UNSIGNED NOT NULL");

            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        $tables = ['tracking_items', 'trackings', 'invoices', 'items', 'customers', 'drivers', 'cars', 'gates'];

        foreach ($tables as $table) {
            if (! Schema::hasColumn($table, 'company_id')) {
                continue;
            }

            $fk = $this->fkName($table);
            if ($fk) {
                Schema::table($table, function (Blueprint $blueprint) use ($fk) {
                    $blueprint->dropForeign($fk);
                });
            }

            DB::statement("ALTER TABLE {$table} MODIFY company_id BIGINT UNSIGNED NULL");

            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->foreign('company_id')->references('id')->on('companies')->nullOnDelete();
            });
        }
    }
};
