<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialGroup extends Model
{
    protected $table = 'social_group';
    protected $primaryKey = 'sg_id';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
