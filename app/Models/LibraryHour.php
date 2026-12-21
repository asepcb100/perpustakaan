<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryHour extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = ['day_of_week', 'is_closed', 'open_time', 'close_time'];
    protected function casts(): array { return ['is_closed' => 'boolean']; }
}
