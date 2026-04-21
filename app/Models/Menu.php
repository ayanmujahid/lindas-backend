<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;
    protected $appends = ['category', 'menuitems', 'cat_header'];
    protected $fillable = [
        'title', 'priority', 'is_active', 'category_id', 'uri'
    ];

    public function getCategoryAttribute(){
        return Category::where('id', $this->category_id)->first();
    }

    public function getMenuitemsAttribute(){
        return Menuitem::where('menu_id', $this->id)->select('category_id', 'priority')->get();
    }

    public function getCatHeaderAttribute(){
        $cat_ids = Menuitem::where('menu_id', $this->id)->pluck('category_id');
        return Category::whereIn('id', $cat_ids)->get();
    }
}
