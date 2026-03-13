<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentRequest extends Model
{
    protected $table = 'appointment_request';
    protected $primaryKey = 'appointment_id';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
