<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuperCategory extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'mega_category_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function megaCategory(){
        return $this->belongsTo(MegaCategory::class);
    }
    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function setActiveStatus(bool $active): void
    {
        $this->update(['is_active' => $active]);

        $this->categories()->each(function ($category) use ($active) {
            $category->setActiveStatus($active);
        });
    }

    protected static function booted()
    {
        static::deleting(function ($superCategory) {
            $superCategory->categories()->each(function ($category) {
                $category->delete();
            });
        });
    }
}
