<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.  
     */
    public function up(): void
    {
        DB::statement("
            UPDATE tickets
            SET lat_odp = '-5.11316512'
            WHERE lat_odp IS NULL
            OR lat_odp = ''
            OR lat_odp = '0'
            OR lat_odp NOT REGEXP '^-?[0-9]+(\\.[0-9]+)?$'
        ");

        DB::statement("
            UPDATE tickets
            SET lng_odp = '105.31130415'
            WHERE lng_odp IS NULL
            OR lng_odp = ''
            OR lng_odp = '0'
            OR lng_odp NOT REGEXP '^-?[0-9]+(\\.[0-9]+)?$'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
