<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('kode_proyek', 20)->unique();
            $table->string('nama_proyek');
            $table->string('client');
            $table->string('lokasi')->nullable();
            $table->string('tipe_pekerjaan')->nullable();
            $table->string('project_manager')->nullable();
            $table->decimal('nilai_kontrak', 18, 2)->default(0);
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->enum('status', ['draft', 'planning', 'running', 'completed', 'cancelled'])
                  ->default('draft');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->unsignedTinyInteger('retensi_pct')->default(5);
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            // Index untuk search & filter
            $table->index('status');
            $table->index('created_by');
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
