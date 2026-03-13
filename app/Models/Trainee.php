<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trainee extends Model
{
    protected $table = 'trainees';

    protected $fillable = [
        'su', 'email', 'password',
        'first_name', 'last_name',
        'training_no', 'specialty_name', 'department_name',
        'is_active', 'gid',
    ];

    // -------------------------------------------------------
    // Accessors / Helpers
    // -------------------------------------------------------

    /**
     * يرجع مصفوفة gids الخاصة بالمتدرب
     * مثال: trainee->gid = "1,3"  →  [1, 3]
     */
    public function getGidsArray(): array
    {
        return SavsoftGroup::parseGids($this->gid);
    }

    /**
     * هل المتدرب منتمٍ لهذه الشعبة؟
     */
    public function inGroup(int $gid): bool
    {
        return in_array($gid, $this->getGidsArray(), true);
    }
}
