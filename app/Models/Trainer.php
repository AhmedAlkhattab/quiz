<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{


    protected $table='trainers';
  protected $fillable=[ 'su','email','password','first_name','last_name','academic_no','department_name','is_active' ];

}
