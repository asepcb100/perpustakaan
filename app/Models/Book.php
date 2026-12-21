<?php

namespace App\Models;

use App\Enums\BookFormat;
use App\Enums\BookSource;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Book extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'category_id', 'shelf_id', 'title', 'slug', 'isbn', 'author', 'publisher_id', 'place_of_publication',
        'year', 'edition', 'subject', 'language', 'pages', 'classification_code',
        'source', 'format', 'grade_level', 'cover_url', 'file_url', 'price', 'is_reference', 'description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_reference' => 'boolean',
            'source' => BookSource::class,
            'format' => BookFormat::class,
        ];
    }

    public static function makeUniqueSlug(string $title, ?string $ignoreId = null): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'buku';
        }

        $slug = $base;
        $counter = 2;

        while (static::withTrashed()
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function shelf(): BelongsTo
    {
        return $this->belongsTo(Shelf::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function copies(): HasMany
    {
        return $this->hasMany(BookCopy::class);
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::make(
            get: function (?string $value) {
                if (! $value) {
                    return null;
                }

                if (preg_match('#^(https?://|/)#i', $value)) {
                    return $value;
                }

                return asset('storage/'.ltrim($value, '/'));
            },
        );
    }

    protected function fileUrl(): Attribute
    {
        return Attribute::make(
            get: function (?string $value) {
                if (! $value) {
                    return null;
                }

                if (preg_match('#^(https?://|/)#i', $value)) {
                    return $value;
                }

                return asset('storage/'.ltrim($value, '/'));
            },
        );
    }
}
