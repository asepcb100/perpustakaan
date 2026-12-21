<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StocktakeItem extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = ['stocktake_id','book_copy_id','expected_location','found_location','expected_condition','found_condition','is_matched','note'];
    protected function casts(): array { return ['is_matched'=>'boolean']; }
    public function stocktake(): BelongsTo { return $this->belongsTo(Stocktake::class); }
    public function bookCopy(): BelongsTo { return $this->belongsTo(BookCopy::class); }
}
