<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'address',
        'phone', 'instagram', 'image'
    ];

    public function categories()
    {
        return $this->hasMany(MenuCategory::class);
    }
}
