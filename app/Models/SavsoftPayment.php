<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftPayment extends Model
{
    protected $table = 'savsoft_payment';
    protected $primaryKey = 'pid';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
