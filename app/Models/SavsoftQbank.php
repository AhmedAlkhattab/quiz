<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftQbank extends Model
{
    protected $table = 'savsoft_qbank';
    protected $primaryKey = 'qid';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
