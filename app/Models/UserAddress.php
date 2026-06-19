<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    protected $fillable = ['user_id', 'blok', 'nomor_rumah', 'is_primary'];

    protected function casts(): array
    {
        return ['is_primary' => 'boolean'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getLabelAttribute(): string
    {
        return "Blok {$this->blok} No. {$this->nomor_rumah}";
    }
}
