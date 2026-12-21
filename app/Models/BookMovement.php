<?php

namespace App\Models;

use App\Enums\MovementType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookMovement extends Model
{
    use HasUuids;
    public $timestamps = false;
    protected $fillable = [
        'book_copy_id', 'user_id', 'movement_type', 'from_location', 'to_location',
        'from_condition', 'to_condition', 'loan_item_id', 'receipt_id', 'write_off_id', 'notes', 'occurred_at', 'created_at',
    ];
    protected function casts(): array
    {
        return ['movement_type' => MovementType::class, 'occurred_at' => 'datetime', 'created_at' => 'datetime'];
    }
    public function bookCopy(): BelongsTo { return $this->belongsTo(BookCopy::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function loanItem(): BelongsTo { return $this->belongsTo(LoanItem::class); }
}
