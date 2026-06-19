<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    protected $fillable = ['category', 'name', 'slug', 'sort_order'];

    public function listings()
    {
        return $this->hasMany(Listing::class, 'subcategory', 'name');
    }
}
