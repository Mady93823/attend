<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'attendance_id',
        'old_status',
        'new_status',
        'edited_by',
        'reason',
    ];

    /**
     * Get the attendance record that owns the log.
     */
    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    /**
     * Get the user who edited the attendance.
     */
    public function editor()
    {
        return $this->belongsTo(User::class, 'edited_by');
    }
}