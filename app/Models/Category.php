<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'cuisine_type', 'description', 'is_active'];

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }
}