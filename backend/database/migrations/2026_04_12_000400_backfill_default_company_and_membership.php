<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('companies') || ! Schema::hasTable('users')) {
            return;
        }

        $companyId = DB::table('companies')->min('id');

        if (! $companyId) {
            $companyId = DB::table('companies')->insertGetId([
                'name' => 'Default',
                'email' => null,
                'phone' => null,
                'address' => null,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (Schema::hasColumn('users', 'company_id')) {
            DB::table('users')
                ->where('role', 'System User')
                ->whereNull('company_id')
                ->update([
                    'company_id' => $companyId,
                    'updated_at' => now(),
                ]);
        }

        $tables = ['gates', 'cars', 'drivers', 'customers', 'items', 'invoices', 'trackings', 'tracking_items'];
        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'company_id')) {
                DB::table($table)->whereNull('company_id')->update(['company_id' => $companyId]);
            }
        }

        if (! Schema::hasTable('company_users')) {
            return;
        }

        $companyIds = DB::table('companies')->pluck('id')->all();
        foreach ($companyIds as $cid) {
            $userIds = DB::table('users')
                ->where('company_id', $cid)
                ->where('role', 'System User')
                ->orderBy('id')
                ->pluck('id')
                ->all();

            if (count($userIds) === 0) {
                continue;
            }

            $rows = [];
            foreach ($userIds as $index => $uid) {
                $rows[] = [
                    'company_id' => $cid,
                    'user_id' => $uid,
                    'role' => $index === 0 ? 'owner' : 'staff',
                    'is_active' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('company_users')->insertOrIgnore($rows);
        }
    }

    public function down(): void
    {
        DB::table('company_users')->truncate();
    }
};
