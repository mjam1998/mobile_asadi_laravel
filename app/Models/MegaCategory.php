<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MegaCategory extends Model
{
    use SoftDeletes;

    protected $fillable=[
        'name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function superCategories(){
        return $this->hasMany(SuperCategory::class);
    }

    public function setActiveStatus(bool $active): void
    {
        $this->update(['is_active' => $active]);

        $this->superCategories()->each(function ($superCategory) use ($active) {
            $superCategory->setActiveStatus($active);
        });
    }

    protected static function booted()
    {
        static::deleting(function ($megaCategory) {
            $megaCategory->superCategories()->each(function ($superCategory) {
                $superCategory->delete();
            });
        });
    }
}
