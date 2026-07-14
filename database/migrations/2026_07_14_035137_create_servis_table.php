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
        Schema::create('servis', function (Blueprint $table) {

            $table->id();

            $table->string('kode_servis')->unique();

            $table->foreignId('pelanggan_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('kendaraan_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('mekanik_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('tanggal_servis');

            $table->text('keluhan');

            $table->text('diagnosa')->nullable();

            $table->decimal('total_jasa',15,2)->default(0);

            $table->decimal('total_sparepart',15,2)->default(0);

            $table->decimal('grand_total',15,2)->default(0);

            $table->enum('status',[
                'Menunggu',
                'Diproses',
                'Selesai',
                'Dibayar'
            ])->default('Menunggu');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servis');
    }
};