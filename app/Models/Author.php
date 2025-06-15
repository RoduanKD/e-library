<?php

namespace App\Models;

use Database\Factories\AuthorFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Rupadana\ApiService\Contracts\HasAllowedFilters;
use Spatie\QueryBuilder\AllowedFilter;

class Author extends Model implements HasAllowedFilters
{
    /** @use HasFactory<AuthorFactory> */
    use HasFactory;

    /**
     * @return AllowedFilter[]
     */
    public static function getAllowedFilters(): array
    {
        return [AllowedFilter::scope('name', 'by_name', ' ')];
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    #[Scope]
    protected function byName(Builder $query, string $value): Builder
    {
        return $query->where('first_name', 'like', "%{$value}%")
            ->orWhere('last_name', 'like', "%{$value}%");
    }

    /**
     * @return Attribute<non-falsy-string, never>
     */
    protected function name(): Attribute
    {
        return Attribute::get(
            function (mixed $value, array $attributes): string {
                /** @var string $firstName */
                $firstName = $attributes['first_name'];

                /** @var string $lastName */
                $lastName = $attributes['last_name'];

                return "{$firstName} {$lastName}";
            },
        );
    }
}
