<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('company_users')) {
            Schema::create('company_users', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('role')->default('staff');
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique(['company_id', 'user_id']);
                $table->index(['user_id', 'company_id']);
            });

            return;
        }

        Schema::table('company_users', function (Blueprint $table) {
            if (! Schema::hasColumn('company_users', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_users');
    }
};
