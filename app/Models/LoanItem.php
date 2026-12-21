<?php

namespace App\Models;

use App\Enums\LoanStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LoanItem extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = [
        'loan_id', 'book_copy_id', 'due_date', 'due_date_original', 'returned_at', 'returned_by',
        'renewal_count', 'status', 'return_condition', 'adjust_note', 'notes',
    ];
    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'due_date_original' => 'date',
            'returned_at' => 'date',
            'status' => LoanStatus::class,
        ];
    }
    public function loan(): BelongsTo { return $this->belongsTo(Loan::class); }
    public function bookCopy(): BelongsTo { return $this->belongsTo(BookCopy::class); }
    public function returnedBy(): BelongsTo { return $this->belongsTo(User::class, 'returned_by'); }
    public function fine(): HasOne { return $this->hasOne(Fine::class); }
}
