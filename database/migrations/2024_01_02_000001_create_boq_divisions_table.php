<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boq_divisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->cascadeOnDelete();
            $table->string('nama_divisi');
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();

            $table->index(['project_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boq_divisions');
    }
};
