<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookReceiptItem extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = ['receipt_id','book_id','request_item_id','qty_good','qty_damaged','unit_price','shelf_id'];
    protected function casts(): array { return ['unit_price'=>'decimal:2']; }
    public function receipt(): BelongsTo { return $this->belongsTo(BookReceipt::class,'receipt_id'); }
    public function book(): BelongsTo { return $this->belongsTo(Book::class); }
    public function requestItem(): BelongsTo { return $this->belongsTo(ProcurementRequestItem::class,'request_item_id'); }
    public function shelf(): BelongsTo { return $this->belongsTo(Shelf::class); }
}
