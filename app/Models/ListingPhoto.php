<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListingPhoto extends Model
{
    public $timestamps = false;

    protected $fillable = ['listing_id', 'file_path', 'sort_order', 'is_cover'];

    protected function casts(): array
    {
        return [
            'is_cover'   => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }
}
