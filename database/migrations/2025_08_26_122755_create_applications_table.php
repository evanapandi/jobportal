<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->nullable()
                  ->constrained('job_vacancies')
                  ->onDelete('cascade');

            // Biodata
            $table->string('full_name', 150);
            $table->date('date_of_birth');
            $table->string('place_of_birth', 100);
            $table->string('phone', 20);
            $table->string('email', 100);
            $table->string('address', 255);
            $table->string('gender', 10);
            $table->string('marital_status', 20);
            $table->string('religion', 20);

            // Pendidikan
            $table->string('education', 20); // misal: SMA, S1, S2
            $table->string('last_education_institution', 150);
            $table->string('major', 100)->nullable();

            // Salary
            $table->decimal('current_salary', 12, 2)->nullable();
            $table->decimal('expected_salary', 12, 2)->nullable();

            // Dokumen
            $table->string('cv_file', 255);
            $table->text('application_resume')->nullable();

            // Status Lamaran
            $table->enum('application_status', [
                'submitted',
                'reviewed',
                'shortlisted',
                'rejected',
                'accepted'
            ])->default('submitted');

            // Lainnya
            $table->timestamp('applied_at')->useCurrent();
            $table->date('available_start_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
