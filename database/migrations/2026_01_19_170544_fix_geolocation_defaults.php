<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: normalisasi data lama
        DB::table('users')
            ->whereNull('lat_now')
            ->update(['lat_now' => -5.11317]);

        DB::table('users')
            ->whereNull('lng_now')
            ->update(['lng_now' => 105.31118]);

        // Step 2: alter kolom
        Schema::table('tickets', function (Blueprint $table) {
            $table->decimal('lat_odp', 10, 8)->nullable()->default(null)->change();
            $table->decimal('lng_odp', 11, 8)->nullable()->default(null)->change();
            $table->string('status')->default('Pending')->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->decimal('lat_now', 10, 8)->default(-5.11317)->change();
            $table->decimal('lng_now', 11, 8)->default(105.31118)->change();
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('lat_odp')->nullable()->change();
            $table->string('lng_odp')->nullable()->change();
            $table->string('status')->default(null)->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('lat_now')->nullable()->change();
            $table->string('lng_now')->nullable()->change();
        });
    }
};