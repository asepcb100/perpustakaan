<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportLog extends Model
{
    use HasFactory, HasUuids;
    protected $fillable = ['user_id','type','filename','total_rows','success_rows','failed_rows','meta','note'];
    protected function casts(): array { return ['meta'=>'array']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
