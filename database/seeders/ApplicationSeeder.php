<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Application;
use App\Models\JobVacancy;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada job vacancy dulu
        $jobVacancy = JobVacancy::first();
        
        if (!$jobVacancy) {
            $jobVacancy = JobVacancy::create([
                'job_title' => 'Software Developer',
                'department' => 'engineering',
                'job_description' => 'Develop software applications',
                'job_requirements' => 'PHP, Laravel experience',
                'job_type' => 'permanent',
                'job_education' => 'bachelor',
                'job_status' => 'open'
            ]);
        }

        // Buat sample application
        Application::create([
            'job_id' => $jobVacancy->id,
            'full_name' => 'John Doe',
            'date_of_birth' => '1990-01-01',
            'place_of_birth' => 'Jakarta',
            'phone' => '08123456789',
            'email' => 'john@example.com',
            'address' => 'Jl. Contoh No. 123',
            'gender' => 'Male',
            'marital_status' => 'Single',
            'religion' => 'Islam',
            'education' => 'S1',
            'last_education_institution' => 'Universitas Indonesia',
            'major' => 'Computer Science',
            'current_salary' => 5000000,
            'expected_salary' => 8000000,
            'cv_file' => 'cv.pdf',
            'application_resume' => 'Experienced developer',
            'application_status' => 'submitted',
            'available_start_date' => '2024-02-01'
        ]);
    }
}
