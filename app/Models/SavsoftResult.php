<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftResult extends Model
{
    protected $table = 'savsoft_result';
    protected $primaryKey = 'rid';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
