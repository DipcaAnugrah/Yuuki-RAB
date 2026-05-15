<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rab_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->cascadeOnDelete();
            $table->string('version_number', 10);       // v1.0, v1.1, v2.0
            $table->string('catatan_revisi')->nullable();
            $table->foreignId('dibuat_oleh')
                  ->constrained('users')
                  ->restrictOnDelete();
            $table->timestamp('tanggal_revisi')->useCurrent();
            $table->boolean('is_active')->default(false);
            $table->boolean('is_locked')->default(false);
            $table->timestamp('locked_at')->nullable();
            $table->foreignId('locked_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->timestamps();

            $table->unique(['project_id', 'version_number']);
            $table->index(['project_id', 'is_active']);
            $table->index(['project_id', 'is_locked']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rab_versions');
    }
};
