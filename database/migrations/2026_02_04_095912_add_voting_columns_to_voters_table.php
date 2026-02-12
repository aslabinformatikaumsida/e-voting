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
        Schema::table('voters', function (Blueprint $table) {
            //tambah status sudah milih (default 0 / belum)
            // $table->boolean('has_voted')->default(false)->after('token');

            $table->foreignId('candidate_id')->nullable()->constrained('candidates')->after('has_voted');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('voters', function (Blueprint $table) {
            $table->dropForeign(['candidate_id']); // Hapus relasi dulu
            $table->dropColumn(['has_voted', 'candidate_id']); // Baru hapus kolom
        });
    }
};
