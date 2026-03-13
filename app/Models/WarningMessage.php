<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarningMessage extends Model
{
    protected $table = 'warning_message';
    protected $primaryKey = 'wid';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
