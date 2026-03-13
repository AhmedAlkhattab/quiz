<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftNotification extends Model
{
    protected $table = 'savsoft_notification';
    protected $primaryKey = 'nid';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
