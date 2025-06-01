<?php

namespace App\Filament\Resources\AuthorResource\Api\Handlers;

use App\Filament\Resources\AuthorResource;
use App\Filament\Resources\AuthorResource\Api\Transformers\AuthorTransformer;
use App\Models\Author;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;

#[Group('Authors')]
class PaginationHandler extends Handlers
{
    public static ?string $uri = '/';
    public static ?string $resource = AuthorResource::class;

    /**
     * List of Author
     */
    public function handler(): AnonymousResourceCollection
    {
        /** @var Builder<Author> $query */
        $query = static::getEloquentQuery();

        $query = QueryBuilder::for($query)
            ->allowedFields($this->getAllowedFields())
            ->allowedSorts($this->getAllowedSorts())
            ->allowedFilters($this->getAllowedFilters())
            ->allowedIncludes($this->getAllowedIncludes())
            ->paginate((int) request()->query('per_page'))
            ->appends(request()->query());

        return AuthorTransformer::collection($query);
    }
}
