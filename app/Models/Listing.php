<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Listing extends Model
{
    protected $fillable = [
        'user_id', 'category', 'subcategory', 'title', 'description',
        'price', 'price_label', 'status', 'contact_wa',
        'is_approved', 'approved_at', 'approved_by', 'sold_at', 'api_token',
    ];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
            'approved_at' => 'datetime',
            'sold_at'     => 'datetime',
            'price'       => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function photos()
    {
        return $this->hasMany(ListingPhoto::class)->orderBy('sort_order');
    }

    public function coverPhoto()
    {
        return $this->hasOne(ListingPhoto::class)->where('is_cover', true)->orderBy('sort_order');
    }

    public function getSlugAttribute(): string
    {
        return \Illuminate\Support\Str::slug($this->title);
    }

    public function getCategoryColorAttribute(): array
    {
        return match($this->category) {
            'preloved' => ['bg' => '#EEEDFE', 'text' => '#3C3489', 'label' => 'Preloved'],
            'jualan'   => ['bg' => '#E1F5EE', 'text' => '#085041', 'label' => 'Jualan'],
            'jasa'     => ['bg' => '#FAEEDA', 'text' => '#633806', 'label' => 'Jasa'],
            default    => ['bg' => '#F1EFE8', 'text' => '#444441', 'label' => $this->category],
        };
    }

    public function scopePublic($query)
    {
        return $query->where('is_approved', true)->where('status', '!=', 'deleted');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->where('is_approved', true);
    }
}
