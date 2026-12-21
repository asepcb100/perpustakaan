<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Enums\LoanStatus;

class Loan extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = ['loan_no', 'member_id', 'user_id', 'loan_date', 'loan_type', 'status', 'notes'];
    protected function casts(): array { return ['loan_date' => 'date', 'status' => LoanStatus::class]; }
    public function member(): BelongsTo { return $this->belongsTo(Member::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function items(): HasMany { return $this->hasMany(LoanItem::class); }
}
