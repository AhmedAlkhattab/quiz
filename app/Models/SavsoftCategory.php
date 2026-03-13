<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftCategory extends Model
{
    protected $table      = 'savsoft_category';
    protected $primaryKey = 'cid';
    public    $incrementing = true;
    public    $timestamps   = false;
    protected $guarded      = [];

    /** الشعب المرتبطة بهذه المادة — many-to-many عبر category_group */
    public function groups()
    {
        return $this->belongsToMany(
            SavsoftGroup::class,
            'category_group',
            'category_id',
            'group_id',
            'cid',
            'gid'
        );
    }

    /** اختبارات هذه المادة */
    public function quizzes()
    {
        return $this->hasMany(SavsoftQuiz::class, 'cid', 'cid');
    }

    /** أسئلة هذه المادة */
    public function questions()
    {
        return $this->hasMany(SavsoftQbank::class, 'cid', 'cid');
    }

    /** CSV شعب هذه المادة — يُستخدم لملء gids في الاختبار */
    public function getGidsCsv(): string
    {
        return $this->groups->pluck('gid')->implode(',') ?: '0';
    }
}
