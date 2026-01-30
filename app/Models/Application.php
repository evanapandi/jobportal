<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Application extends Model
{
    use HasFactory;

    protected $casts = [
        'applied_at' => 'datetime',
        'date_of_birth' => 'date',
        'available_start_date' => 'date',
    ];

    protected $fillable = [
        'job_id',
        'full_name',
        'date_of_birth', 
        'place_of_birth',
        'phone',
        'email',
        'address',
        'gender',
        'marital_status',
        'religion',
        'education',
        'last_education_institution',
        'major',
        'current_salary',
        'expected_salary',
        'cv_file',
        'application_resume',
        'application_status',
        'applied_at',
        'available_start_date',
    ];

    /** 
     * Get the job that the application belongs to.
     */
    public function job(): BelongsTo
    {
        return $this->belongsTo(JobVacancy::class, 'job_id');
    }

}
