<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookReceipt extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = ['receipt_number','received_at','source','supplier','invoice_no','purchased_at','funding_source_id','donor_name','received_by','note'];
    protected function casts(): array { return ['received_at'=>'date','purchased_at'=>'date']; }
    public function fundingSource(): BelongsTo { return $this->belongsTo(FundingSource::class); }
    public function receiver(): BelongsTo { return $this->belongsTo(User::class,'received_by'); }
    public function items(): HasMany { return $this->hasMany(BookReceiptItem::class,'receipt_id'); }
}
