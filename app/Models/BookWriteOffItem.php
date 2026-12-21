<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookWriteOffItem extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = ['write_off_id','book_copy_id','condition','book_value','reason','note'];
    protected function casts(): array { return ['book_value'=>'decimal:2']; }
    public function writeOff(): BelongsTo { return $this->belongsTo(BookWriteOff::class,'write_off_id'); }
    public function bookCopy(): BelongsTo { return $this->belongsTo(BookCopy::class); }
}
