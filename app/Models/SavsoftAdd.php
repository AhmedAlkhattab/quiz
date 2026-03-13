<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftAdd extends Model
{
    protected $table = 'savsoft_add';
    protected $primaryKey = 'add_id';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
