<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftAnswer extends Model
{
    protected $table = 'savsoft_answers';
    protected $primaryKey = 'aid';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
