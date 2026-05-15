<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->cascadeOnDelete();
            $table->foreignId('version_id')
                  ->nullable()
                  ->constrained('rab_versions')
                  ->nullOnDelete();
            $table->foreignId('requested_by')
                  ->constrained('users')
                  ->restrictOnDelete();
            $table->foreignId('reviewed_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            // jenis: lock_baseline, restore_version, update_rab, termin
            $table->string('jenis', 60);
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->text('catatan_reviewer')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'status']);
            $table->index(['requested_by', 'status']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approvals');
    }
};
