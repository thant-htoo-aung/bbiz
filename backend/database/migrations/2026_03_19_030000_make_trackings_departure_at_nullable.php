<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE trackings MODIFY departure_at DATETIME NULL');
    }

    public function down(): void
    {
        DB::statement('UPDATE trackings SET departure_at = NOW() WHERE departure_at IS NULL');
        DB::statement('ALTER TABLE trackings MODIFY departure_at DATETIME NOT NULL');
    }
};
