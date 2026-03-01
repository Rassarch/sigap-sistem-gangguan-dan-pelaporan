<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            // Tracking
            $table->string('tracking_hash', 10)->unique();
            $table->string('no_tiket')->unique();
            $table->string('tracking_code', 10)->unique();

            // Pelanggan
            $table->string('id_pelanggan');
            $table->string('nama_pelanggan')->nullable();
            $table->string('layanan')->nullable();

            // Gangguan
            $table->string('jenis_gangguan');
            $table->index(['id_odp', 'created_at']);
            $table->string('id_odp')->nullable();

            // Status
            $table->enum('status', [
                'open',
                'on_progress',
                'final_testing',
                'closed'
            ])->default('open');

            // Flag
            $table->boolean('is_massal')->default(false);

            // Teknisi
            $table->foreignId('teknisi_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Estimasi Kedatangan
            $table->timestamp('estimated_arrival')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
