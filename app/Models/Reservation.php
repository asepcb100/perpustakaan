<?php
namespace App\Models;
use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = ['book_id','member_id','book_copy_id','queued_at','ready_at','expires_at','fulfilled_at','canceled_at','status','note'];
    protected function casts(): array { return ['queued_at'=>'datetime','ready_at'=>'datetime','expires_at'=>'datetime','fulfilled_at'=>'datetime','canceled_at'=>'datetime','status'=>ReservationStatus::class]; }
    public function book(): BelongsTo { return $this->belongsTo(Book::class); }
    public function member(): BelongsTo { return $this->belongsTo(Member::class); }
    public function bookCopy(): BelongsTo { return $this->belongsTo(BookCopy::class); }
}
