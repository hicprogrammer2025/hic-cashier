<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSchoolYear extends Model
{
    protected $fillable = [
        'student_id',
        'program_id',
        'year_level_id',
        'academic_year',
        'semester',
        'total_units'
    ];

    protected $appends = ['total_particulars'];

    public function yearLevel()
    {
        return $this->belongsTo(YearLevel::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function particulars()
    {
        return $this->hasMany(Particular::class, 'student_school_year_id', 'id');
    }

    public function getTotalParticularsAttribute()
    {
        return $this->particulars()->get()->reduce(function($carry, $item) {
            return (float) ($carry + $item->amount);
        }, 0);
    }

    public function studentFees()
    {
        return $this->hasMany(StudentFee::class);
    }
}
