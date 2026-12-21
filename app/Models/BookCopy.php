<?php

namespace App\Models;

use App\Enums\CopyCondition;
use App\Enums\CopyLocation;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookCopy extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'book_id', 'inventory_number', 'barcode', 'qr_token', 'acquisition_type', 'received_at',
        'purchase_year', 'purchase_price', 'funding_source_id', 'donor_name', 'shelf_id',
        'condition', 'location', 'label_printed_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'received_at' => 'date',
            'purchase_price' => 'decimal:2',
            'label_printed_at' => 'datetime',
            'condition' => CopyCondition::class,
            'location' => CopyLocation::class,
        ];
    }

    public function book(): BelongsTo { return $this->belongsTo(Book::class); }
    public function fundingSource(): BelongsTo { return $this->belongsTo(FundingSource::class); }
    public function shelf(): BelongsTo { return $this->belongsTo(Shelf::class); }
    public function movements(): HasMany { return $this->hasMany(BookMovement::class); }
    public function loanItems(): HasMany { return $this->hasMany(LoanItem::class); }
}
