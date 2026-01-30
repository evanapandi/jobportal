<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'status',
    ];

    /**
     * Get the job vacancies for the department.
     */
    public function jobVacancies(): HasMany
    {
        return $this->hasMany(JobVacancy::class, 'department_id');
    }
}
