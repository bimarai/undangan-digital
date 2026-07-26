<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invitation extends Model
{
    protected $guarded = ['id'];

    // Relasi ke tabel RSVPs
    public function rsvps(): HasMany
    {
        return $this->hasMany(Rsvp::class);
    }
}