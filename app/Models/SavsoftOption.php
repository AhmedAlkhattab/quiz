<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftOption extends Model
{
    protected $table = 'savsoft_options';
    protected $primaryKey = 'oid';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
