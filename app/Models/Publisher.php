<?php

namespace App\Models;

use Database\Factories\PublisherFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Rupadana\ApiService\Contracts\HasAllowedFilters;
use Spatie\QueryBuilder\AllowedFilter;

class Publisher extends Model implements HasAllowedFilters
{
    /** @use HasFactory<PublisherFactory> */
    use HasFactory;

    /**
     * @return AllowedFilter[]
     */
    public static function getAllowedFilters(): array
    {
        return [AllowedFilter::partial(
            name: 'name',
            arrayValueDelimiter: ' '
        )];
    }
}
