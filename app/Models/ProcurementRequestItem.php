<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcurementRequestItem extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = ['request_id','book_id','title','isbn','publisher','qty_requested','est_price'];
    protected function casts(): array { return ['est_price'=>'decimal:2']; }
    public function request(): BelongsTo { return $this->belongsTo(ProcurementRequest::class,'request_id'); }
    public function book(): BelongsTo { return $this->belongsTo(Book::class); }
}
