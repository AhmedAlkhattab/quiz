<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialGroupJoined extends Model
{
    protected $table = 'social_group_joined';
    protected $primaryKey = 'join_id';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
