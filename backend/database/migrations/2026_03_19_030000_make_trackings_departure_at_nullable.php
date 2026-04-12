<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trackings', function (Blueprint $table) {
            $table->dateTime('departure_at')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement('UPDATE trackings SET departure_at = NOW() WHERE departure_at IS NULL');
        Schema::table('trackings', function (Blueprint $table) {
            $table->dateTime('departure_at')->nullable(false)->change();
        });
    }
};
