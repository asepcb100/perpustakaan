<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fine extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = [
        'loan_item_id', 'late_days', 'rate_applied', 'admin_fee', 'amount', 'due_date_ref',
        'is_paid', 'paid_at', 'paid_to', 'waived_reason', 'notes',
    ];
    protected function casts(): array
    {
        return [
            'rate_applied' => 'decimal:2',
            'admin_fee' => 'decimal:2',
            'amount' => 'decimal:2',
            'due_date_ref' => 'date',
            'is_paid' => 'boolean',
            'paid_at' => 'datetime',
        ];
    }
    public function loanItem(): BelongsTo { return $this->belongsTo(LoanItem::class); }
    public function paidTo(): BelongsTo { return $this->belongsTo(User::class, 'paid_to'); }
}
