<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftQuiz extends Model
{
    protected $table      = 'savsoft_quiz';
    protected $primaryKey = 'quid';
    public    $incrementing = true;
    public    $timestamps   = false;
    protected $guarded      = [];

    /** المادة المرتبطة بهذا الاختبار */
    public function subject()
    {
        return $this->belongsTo(SavsoftCategory::class, 'cid', 'cid');
    }
}
