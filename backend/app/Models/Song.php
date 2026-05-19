<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Song extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'title',
        'lyrics',
        'author',
        'bible_reference',
        'key_signature',
        'verse_count',
        'category_id',
        'audio_url',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    /**
     * Scope for PostgreSQL full-text search
     */
    public function scopeSearch($query, string $keyword)
    {
        if (\Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql') {
            $sanitized = str_replace(['&', '|', '!', '(', ')', ':', '*', "'"], ' ', $keyword);
            $tsquery = collect(explode(' ', $sanitized))
                ->filter()
                ->map(fn($word) => $word . ':*')
                ->implode(' & ');

            return $query->whereRaw("search_vector @@ to_tsquery('indonesian', ?)", [$tsquery])
                ->orderByRaw("ts_rank(search_vector, to_tsquery('indonesian', ?)) DESC", [$tsquery]);
        }

        return $query->where('title', 'like', "%{$keyword}%")
                     ->orWhere('lyrics', 'like', "%{$keyword}%");
    }
}
