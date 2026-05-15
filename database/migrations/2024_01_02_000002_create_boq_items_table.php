<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boq_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')
                  ->constrained('boq_divisions')
                  ->cascadeOnDelete();
            $table->string('kode_item', 20)->nullable();
            $table->string('nama_item');
            $table->decimal('volume', 15, 4)->default(0);
            $table->string('satuan', 20)->default('unit');
            $table->decimal('harga_satuan', 18, 2)->default(0);
            // subtotal dihitung: volume × harga_satuan (stored for query performance)
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->decimal('realisasi', 18, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();

            $table->index(['division_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boq_items');
    }
};
