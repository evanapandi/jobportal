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
        Schema::table('job_vacancies', function (Blueprint $table) {
            // Tambahkan kolom department_id
            $table->foreignId('department_id')->nullable()->after('job_title')->constrained('departments')->onDelete('set null');
        });
        
        // Migrasi data dari kolom department (string) ke department_id
        // Kita akan melakukan ini setelah departments table terisi data
        // Untuk sementara, kolom department lama tetap ada
        
        // Setelah data dimigrasi, hapus kolom department lama
        // Schema::table('job_vacancies', function (Blueprint $table) {
        //     $table->dropColumn('department');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_vacancies', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');
        });
    }
};
