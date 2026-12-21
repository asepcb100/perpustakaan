<?php

namespace App\Models;

use App\Enums\VisitMethod;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visit extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = [
        'member_id', 'visitor_name', 'visitor_type', 'purpose', 'class_name', 'method',
        'recorded_by', 'visited_at', 'visit_date', 'notes',
    ];
    protected function casts(): array
    {
        return ['visited_at' => 'datetime', 'visit_date' => 'date', 'method' => VisitMethod::class];
    }
    public function member(): BelongsTo { return $this->belongsTo(Member::class); }
    public function recorder(): BelongsTo { return $this->belongsTo(User::class, 'recorded_by'); }
}
