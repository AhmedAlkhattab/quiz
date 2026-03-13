<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyMaterial extends Model
{
    protected $table = 'study_material';
    protected $primaryKey = 'stid';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
