<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('job_title', 150);
            $table->string('department', 100);
            $table->text('job_description');     // deskripsi panjang
            $table->text('job_requirements');    // bisa list persyaratan
            $table->enum('job_type', ['permanent','contract','internship']);
            $table->string('required_education', 100);
            $table->enum('job_status', ['open','close'])->default('open');
            $table->string('location', 150)->nullable();
            $table->date('application_deadline')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};
