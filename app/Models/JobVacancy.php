<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobVacancy extends Model
{

    use HasFactory;


    // NOTE:
    // - Kolom utama relasi department adalah `department_id`
    // - Kolom legacy `department` (string) masih ada untuk kompatibilitas
    protected $fillable = [
        'job_title',
        'department_id',
        'job_description',
        'job_requirements',
        'job_type',
        'required_education',
        'job_status',
        'location',
        'application_deadline',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $jobVacancy): void {
            // Isi kolom legacy `department` otomatis dari relasi Department (agar tidak kosong).
            if (!empty($jobVacancy->department_id)) {
                try {
                    $department = $jobVacancy->departmentRelation()->first();
                    if ($department) {
                        $jobVacancy->setAttribute('department', $department->code ?? $department->name);
                    }
                } catch (\Throwable $e) {
                    // Abaikan bila relasi belum siap / migrasi belum lengkap
                }
            }
        });
    }

    /**
     * Get the applications for the job vacancy.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'job_id');
    }

    /**
     * Department relasi (FK: department_id).
     */
    public function departmentRelation(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}


