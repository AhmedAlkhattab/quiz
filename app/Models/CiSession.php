<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CiSession extends Model
{
    protected $table = 'ci_sessions';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $guarded = [];
}
