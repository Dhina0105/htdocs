<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable =[
        'name','phone','service','counselor','appointment_date','appointment_time',
    ];
}
