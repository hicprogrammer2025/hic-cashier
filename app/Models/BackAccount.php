<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackAccount extends Model
{
    protected $fillable = [
        'student_school_year_id',
        'amount'
    ];
}
