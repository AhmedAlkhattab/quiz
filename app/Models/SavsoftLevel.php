<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftLevel extends Model
{
    protected $table = 'savsoft_level';
    protected $primaryKey = 'lid';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
