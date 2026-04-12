<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function indexExists(string $table, string $indexName): bool
    {
        $db = DB::getDatabaseName();
        $rows = DB::select(
            'SELECT 1 FROM information_schema.statistics WHERE table_schema = ? AND table_name = ? AND index_name = ? LIMIT 1',
            [$db, $table, $indexName]
        );

        return count($rows) > 0;
    }

    private function ensureCompanyId(string $table): void
    {
        $indexName = $table.'_company_id_index';

        Schema::table($table, function (Blueprint $blueprint) use ($table, $indexName) {
            if (! Schema::hasColumn($table, 'company_id')) {
                $blueprint->foreignId('company_id')->nullable()->constrained()->nullOnDelete()->after('id');
            }
        });

        if (Schema::hasColumn($table, 'company_id') && ! $this->indexExists($table, $indexName)) {
            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                $blueprint->index('company_id');
            });
        }
    }

    private function ensureCompositeUnique(string $table, string $singleIndexName, string $compositeIndexName, string $singleColumn, array $compositeColumns): void
    {
        if ($this->indexExists($table, $singleIndexName)) {
            Schema::table($table, function (Blueprint $blueprint) use ($singleIndexName) {
                $blueprint->dropUnique($singleIndexName);
            });
        }

        if (! $this->indexExists($table, $compositeIndexName)) {
            Schema::table($table, function (Blueprint $blueprint) use ($compositeColumns) {
                $blueprint->unique($compositeColumns);
            });
        }
    }

    public function up(): void
    {
        $this->ensureCompanyId('gates');
        $this->ensureCompanyId('cars');
        $this->ensureCompanyId('drivers');
        $this->ensureCompanyId('customers');
        $this->ensureCompanyId('items');
        $this->ensureCompanyId('invoices');
        $this->ensureCompanyId('trackings');
        $this->ensureCompanyId('tracking_items');

        $this->ensureCompositeUnique(
            'cars',
            'cars_plate_number_unique',
            'cars_company_id_plate_number_unique',
            'plate_number',
            ['company_id', 'plate_number']
        );
        $this->ensureCompositeUnique(
            'drivers',
            'drivers_license_number_unique',
            'drivers_company_id_license_number_unique',
            'license_number',
            ['company_id', 'license_number']
        );
        $this->ensureCompositeUnique(
            'customers',
            'customers_email_unique',
            'customers_company_id_email_unique',
            'email',
            ['company_id', 'email']
        );
        $this->ensureCompositeUnique(
            'invoices',
            'invoices_invoice_number_unique',
            'invoices_company_id_invoice_number_unique',
            'invoice_number',
            ['company_id', 'invoice_number']
        );
    }

    public function down(): void
    {
    }
};
