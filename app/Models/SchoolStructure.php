<?php

namespace App\Models;

use App\Enums\StructureRole;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolStructure extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'nip',
        'role',
        'position_label',
        'phone',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'role' => StructureRole::class,
            'is_active' => 'boolean',
        ];
    }
}
