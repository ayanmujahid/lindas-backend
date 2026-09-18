<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $appends = ['image_url', 'type', 'clean_name'];
    protected $with = ['children'];
    protected $fillable = [
        'name',
        'slug',
        'is_active',
        'parent_id',
        'is_featured'
    ];
    public function image()
    {
        return $this->morphOne(File::class, 'fileable');
    }
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id', 'id');
    }
    public function childrenactive()
    {
        return $this->hasMany(Category::class, 'parent_id', 'id')->where('is_active', 1);
    }
    public function parent()
    {
        return $this->hasOne(Category::class, 'id', 'parent_id');
    }



    public function getImageUrlAttribute()
    {
        $file = $this->image()->first();

        if ($file && $file->url) {
            return asset('storage/' . $file->url);
        }

        return asset('images/default.png');
    }

    
    public function getTypeAttribute()
    {
        return $this->parent_id == 0 ? 'Main Category' : 'Sub Category';
    }


    public function products()
    {
        return $this->belongsToMany(Product::class, 'category_product', 'category_id', 'product_id');
    }

  public function getCleanNameAttribute()
{
    $name = $this->name;

    // remove anything in brackets like (54)
    $name = preg_replace('/\(\d+\)/', '', $name);

    // remove leading numbers (54 Accessories)
    $name = preg_replace('/^\d+[\s\-_.]*/', '', $name);

    // remove trailing numbers (Accessories 54)
    $name = preg_replace('/[\s\-_.]*\d+$/', '', $name);

    // remove numbers inside words (54Accessories, Accessories54)
    $name = preg_replace('/\d+/', '', $name);

    // replace separators with space
    $name = preg_replace('/[\-_\.]+/', ' ', $name);

    // normalize whitespace
    return trim(preg_replace('/\s+/', ' ', $name));
}
}
