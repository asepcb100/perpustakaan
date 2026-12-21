<?php
namespace App\Models;
use App\Enums\StocktakeStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stocktake extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = ['code','title','shelf_id','status','created_by','started_at','finished_at','note'];
    protected function casts(): array { return ['started_at'=>'datetime','finished_at'=>'datetime','status'=>StocktakeStatus::class]; }
    public function shelf(): BelongsTo { return $this->belongsTo(Shelf::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class,'created_by'); }
    public function items(): HasMany { return $this->hasMany(StocktakeItem::class); }
}
