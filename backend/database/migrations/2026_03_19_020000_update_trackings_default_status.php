<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE trackings ALTER status SET DEFAULT 'planned'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE trackings ALTER status SET DEFAULT 'departed'");
    }
};
