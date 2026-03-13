<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavsoftGroup extends Model
{
    protected $table      = 'savsoft_group';
    protected $primaryKey = 'gid';
    public    $incrementing = true;
    public    $timestamps   = false;
    protected $guarded      = [];

    /** المواد المرتبطة بهذه الشعبة */
    public function subjects()
    {
        return $this->belongsToMany(
            SavsoftCategory::class,
            'category_group',
            'group_id',
            'category_id',
            'gid',
            'cid'
        );
    }

    // -------------------------------------------------------
    // Helpers — CSV ↔ Array
    // -------------------------------------------------------

    public static function parseGids(?string $csv): array
    {
        if (empty($csv)) return [];
        return array_values(array_unique(array_filter(
            array_map('intval', explode(',', (string) $csv))
        )));
    }

    public static function encodeGids(array $gids): string
    {
        return implode(',', array_values(array_unique(
            array_filter(array_map('intval', $gids))
        )));
    }

    public static function intersects(?string $csvA, ?string $csvB): bool
    {
        if (empty($csvA) || empty($csvB)) return false;
        return !empty(array_intersect(self::parseGids($csvA), self::parseGids($csvB)));
    }
}
