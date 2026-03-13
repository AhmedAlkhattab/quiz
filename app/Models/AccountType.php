<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountType extends Model
{
    protected $table = 'account_type';
    protected $primaryKey = 'account_id';
    public $incrementing = true;
    public $timestamps = false;
    protected $guarded = [];
}
