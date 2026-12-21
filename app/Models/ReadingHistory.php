<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingHistory extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'member_id',
        'book_id',
        'started_at',
        'last_read_at',
        'ended_at',
        'progress_percent',
        'progress_note',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'last_read_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
