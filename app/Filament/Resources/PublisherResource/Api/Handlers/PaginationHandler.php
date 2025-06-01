<?php

namespace App\Filament\Resources\PublisherResource\Api\Handlers;

use App\Filament\Resources\PublisherResource;
use App\Filament\Resources\PublisherResource\Api\Transformers\PublisherTransformer;
use App\Models\Publisher;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;

#[Group('Publishers')]
class PaginationHandler extends Handlers
{
    public static ?string $uri = '/';
    public static ?string $resource = PublisherResource::class;

    /**
     * List of Publisher
     */
    public function handler(): AnonymousResourceCollection
    {
        /** @var Builder<Publisher> $query */
        $query = static::getEloquentQuery();

        $query = QueryBuilder::for($query)
            ->allowedFields($this->getAllowedFields())
            ->allowedSorts($this->getAllowedSorts())
            ->allowedFilters($this->getAllowedFilters())
            ->allowedIncludes($this->getAllowedIncludes())
            ->paginate((int) request()->query('per_page'))
            ->appends(request()->query());

        return PublisherTransformer::collection($query);
    }
}
