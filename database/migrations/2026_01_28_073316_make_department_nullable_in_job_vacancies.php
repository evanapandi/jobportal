<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Buat kolom department nullable karena sudah menggunakan department_id
        // Menggunakan raw SQL untuk kompatibilitas yang lebih baik
        DB::statement('ALTER TABLE `job_vacancies` MODIFY COLUMN `department` VARCHAR(100) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan ke not null jika perlu rollback
        DB::statement('ALTER TABLE `job_vacancies` MODIFY COLUMN `department` VARCHAR(100) NOT NULL');
    }
};
