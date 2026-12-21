<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class SiteVisit extends Model
{
    use HasFactory;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'visited_at',
        'visit_date',
        'path',
        'route_name',
        'ip_hash',
        'user_agent',
        'user_id',
        'member_id',
        'session_id',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $visit): void {
            if (! $visit->getKey()) {
                $visit->{$visit->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'visited_at' => 'datetime',
            'visit_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
