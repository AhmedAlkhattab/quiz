<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftquizCustomForm extends Model
{
    protected $table = 'savsoftquiz_custom_form';
    protected $primaryKey = 'field_id';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
