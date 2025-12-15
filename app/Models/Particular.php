<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Particular extends Model
{
    protected $fillable = [
        'name',
        'student_school_year_id',
        'payment_completed_at',
        'or_number',
        'amount',
    ];

    public function studentSchoolYear()
    {
        return $this->belongsTo(StudentSchoolYear::class);
    }
}
