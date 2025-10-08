<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $fillable = [
        'name',
        'default_years',
        'is_active',
        'description'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'default_years' => 'integer'
    ];

    /**
     * Get the students for the department.
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Get active departments only.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the available years for this department.
     */
    public function getAvailableYearsAttribute()
    {
        return range(1, $this->default_years);
    }

    /**
     * Get student count for a specific year.
     */
    public function getStudentCountForYear($year)
    {
        return $this->students()->where('year', $year)->count();
    }

    /**
     * Get total student count.
     */
    public function getTotalStudentsAttribute()
    {
        return $this->students()->count();
    }

    /**
     * Get total student count (method version).
     */
    public function getTotalStudentCount()
    {
        return $this->students()->count();
    }
}
