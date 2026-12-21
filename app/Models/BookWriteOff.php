<?php
namespace App\Models;
use App\Enums\WriteOffStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookWriteOff extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = ['document_number','proposed_at','approved_at','reason','status','proposed_by','approved_by','total_value','note'];
    protected function casts(): array { return ['proposed_at'=>'date','approved_at'=>'date','total_value'=>'decimal:2','status'=>WriteOffStatus::class]; }
    public function proposer(): BelongsTo { return $this->belongsTo(User::class,'proposed_by'); }
    public function approver(): BelongsTo { return $this->belongsTo(User::class,'approved_by'); }
    public function items(): HasMany { return $this->hasMany(BookWriteOffItem::class,'write_off_id'); }
}
