<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah version_id ke boq_divisions
        Schema::table('boq_divisions', function (Blueprint $table) {
            $table->foreignId('version_id')
                  ->nullable()
                  ->after('project_id')
                  ->constrained('rab_versions')
                  ->nullOnDelete();
            $table->index('version_id');
        });

        // Tambah version_id ke boq_items
        Schema::table('boq_items', function (Blueprint $table) {
            $table->foreignId('version_id')
                  ->nullable()
                  ->after('division_id')
                  ->constrained('rab_versions')
                  ->nullOnDelete();
            $table->index('version_id');
        });
    }

    public function down(): void
    {
        Schema::table('boq_divisions', function (Blueprint $table) {
            $table->dropForeign(['version_id']);
            $table->dropColumn('version_id');
        });
        Schema::table('boq_items', function (Blueprint $table) {
            $table->dropForeign(['version_id']);
            $table->dropColumn('version_id');
        });
    }
};
