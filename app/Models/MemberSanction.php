<?php
namespace App\Models;
use App\Enums\SanctionType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberSanction extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = ['member_id','type','reason','starts_at','ends_at','created_by','revoked_by','revoked_at','revoke_reason'];
    protected function casts(): array { return ['starts_at'=>'date','ends_at'=>'date','revoked_at'=>'datetime','type'=>SanctionType::class]; }
    public function member(): BelongsTo { return $this->belongsTo(Member::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class,'created_by'); }
    public function revoker(): BelongsTo { return $this->belongsTo(User::class,'revoked_by'); }
}
