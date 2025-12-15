<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentDiscount extends Model
{
    protected $fillable = [
        'student_school_year_id',
        'discount_id',
        'amount',
        'discount_description'
    ];
}
