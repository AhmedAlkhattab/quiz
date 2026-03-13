<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftUsersCustom extends Model
{
    protected $table = 'savsoft_users_custom';
    protected $primaryKey = 'c_id';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
