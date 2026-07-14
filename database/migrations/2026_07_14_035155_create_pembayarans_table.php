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
        Schema::create('pembayarans', function (Blueprint $table) {

            $table->id();

            $table->foreignId('servis_id')
                ->unique()
                ->constrained('servis')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->date('tanggal');

            $table->decimal('total_jasa',12,2);

            $table->decimal('total_sparepart',12,2);

            $table->decimal('grand_total',12,2);

            $table->decimal('bayar',12,2);

            $table->decimal('kembalian',12,2);

            $table->enum('metode',[
                'Cash',
                'Transfer',
                'QRIS'
            ]);

            $table->enum('status',[
                'Belum Lunas',
                'Lunas'
            ])->default('Belum Lunas');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};