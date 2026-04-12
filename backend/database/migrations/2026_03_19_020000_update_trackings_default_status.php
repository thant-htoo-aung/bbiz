<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();
        if ($driver === 'sqlite') {
            return;
        }

        if ($driver === 'pgsql') {
            DB::statement("ALTER TABLE trackings ALTER COLUMN status SET DEFAULT 'planned'");

            return;
        }

        DB::statement("ALTER TABLE trackings ALTER status SET DEFAULT 'planned'");
    }

    public function down(): void
    {
        $driver = DB::getDriverName();
        if ($driver === 'sqlite') {
            return;
        }

        if ($driver === 'pgsql') {
            DB::statement("ALTER TABLE trackings ALTER COLUMN status SET DEFAULT 'departed'");

            return;
        }

        DB::statement("ALTER TABLE trackings ALTER status SET DEFAULT 'departed'");
    }
};
