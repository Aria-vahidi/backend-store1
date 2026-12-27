<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patients extends Model
{
      protected $fillable = [
        'first_name',
        'last_name',
        'national_code',
        'date_of_birth',
        'gender',
        'insurance_type',
        'medical_history',

    ];

}
