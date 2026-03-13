<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftQcl extends Model
{
    protected $table = 'savsoft_qcl';
    protected $primaryKey = 'qcl_id';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
