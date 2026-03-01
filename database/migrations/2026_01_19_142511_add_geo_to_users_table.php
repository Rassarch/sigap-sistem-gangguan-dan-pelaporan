    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        /**
         * Run the migrations.
         */
        public function up(): void
        {
            Schema::table('users', function (Blueprint $table) {
                $table->string('lat_now')->nullable(); // Posisi real-time teknisi
                $table->string('lng_now')->nullable();
                $table->timestamp('last_location_update')->nullable();
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn(['lat_now', 'lng_now', 'last_location_update']);
            });
        }
    };
