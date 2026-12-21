<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shelf extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['code', 'name', 'location'];

    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
}
