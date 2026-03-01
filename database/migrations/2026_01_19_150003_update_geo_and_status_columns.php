<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * STEP 1
         * Normalisasi data lama (AMAN untuk strict mode)
         */
        DB::statement("
            UPDATE tickets
            SET lat_odp = -5.1158
            WHERE lat_odp IS NULL
               OR CAST(lat_odp AS CHAR) = ''
               OR CAST(lat_odp AS CHAR) = '0'
               OR CAST(lat_odp AS CHAR) NOT REGEXP '^-?[0-9]+(\\.[0-9]+)?$'
        ");

        DB::statement("
            UPDATE tickets
            SET lng_odp = 105.3069
            WHERE lng_odp IS NULL
               OR CAST(lng_odp AS CHAR) = ''
               OR CAST(lng_odp AS CHAR) = '0'
               OR CAST(lng_odp AS CHAR) NOT REGEXP '^-?[0-9]+(\\.[0-9]+)?$'
        ");

        /**
         * STEP 2
         * Update struktur tabel tickets
         */
        Schema::table('tickets', function (Blueprint $table) {
            $table->decimal('lat_odp', 10, 8)
                  ->default(-5.1158)
                  ->change();

            $table->decimal('lng_odp', 11, 8)
                  ->default(105.3069)
                  ->change();

            $table->string('status')
                  ->default('Pending')
                  ->change();
        });

        /**
         * STEP 3
         * Update struktur tabel users
         */
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('lat_now', 10, 8)
                  ->nullable()
                  ->change();

            $table->decimal('lng_now', 11, 8)
                  ->nullable()
                  ->change();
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
