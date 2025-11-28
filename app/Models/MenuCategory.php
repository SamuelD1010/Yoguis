<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuCategory extends Model
{
    protected $fillable = ['place_id', 'name'];

    public function place()
    {
        return $this->belongsTo(Place::class);
    }

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }
}
