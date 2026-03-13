<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftquizSetting extends Model
{
    protected $table = 'savsoftquiz_setting';
    protected $primaryKey = 'setting_id';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
