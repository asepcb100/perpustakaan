<?php
namespace App\Models;
use App\Enums\ProcurementStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProcurementRequest extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = ['number','title','target_group','needed_by','requested_by','status','approved_by','approved_at','closed_reason','note'];
    protected function casts(): array { return ['needed_by'=>'date','approved_at'=>'datetime','status'=>ProcurementStatus::class]; }
    public function requester(): BelongsTo { return $this->belongsTo(User::class,'requested_by'); }
    public function approver(): BelongsTo { return $this->belongsTo(User::class,'approved_by'); }
    public function items(): HasMany { return $this->hasMany(ProcurementRequestItem::class,'request_id'); }
}
