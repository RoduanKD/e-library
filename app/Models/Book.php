<?php

namespace App\Models;

use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Rupadana\ApiService\Contracts\HasAllowedFilters;
use Spatie\QueryBuilder\AllowedFilter;

class Book extends Model implements HasAllowedFilters
{
    /** @use HasFactory<BookFactory> */
    use HasFactory;

    /**
     * @return (string|AllowedFilter)[]
     */
    public static function getAllowedFilters(): array
    {
        return [
            'title',
            AllowedFilter::exact('author_id'),
            AllowedFilter::exact('publisher_id'),
        ];
    }

    /**
     * @return BelongsTo<Author, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    /**
     * @return BelongsTo<Publisher, $this>
     */
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    protected function casts(): array
    {
        return [
            'price' => 'double',
        ];
    }
}
