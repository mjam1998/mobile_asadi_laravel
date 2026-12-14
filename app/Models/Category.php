<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Product;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
      'name',
      'super_category_id',
      'slug',
      'meta_title',
      'meta_description',
      'keywords',
        'image',
        'image_alt',
        'image_title',
        'is_list',
        'is_active',

    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function superCategory(){
        return $this->belongsTo(SuperCategory::class);
    }
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function setActiveStatus(bool $active): void
    {
        $this->update(['is_active' => $active]);

        $this->products()->each(function ($product) use ($active) {
            $product->setActiveStatus($active);
        });
    }

    protected static function booted()
    {
        static::deleting(function ($category) {
            $category->update([
                'slug'=> $category->slug . '_deleted_'.time()
            ]);
            $category->products()->each(function ($product) {
                $product->delete();
            });
        });
    }
}
