<?php

namespace App\Filament\Resources\PublisherResource\Api\Handlers;

use App\Filament\Resources\PublisherResource;
use App\Filament\Resources\PublisherResource\Api\Transformers\PublisherTransformer;
use App\Models\Publisher;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;

#[Group('Publishers')]
class DetailHandler extends Handlers
{
    public static ?string $uri = '/{id}';
    /** @var ?class-string<PublisherResource> */
    public static ?string $resource = PublisherResource::class;

    /**
     * Show Publisher
     */
    public function handler(Request $request): PublisherTransformer|JsonResponse
    {
        $id = $request->route('id');

        /** @var Builder<Publisher> $query */
        $query = static::getEloquentQuery();

        /** @var string $key */
        $key = static::getKeyName();

        $query = QueryBuilder::for(
            $query->where($key, $id)
        )
            ->first();

        if (! $query) {
            return static::sendNotFoundResponse();
        }

        return new PublisherTransformer($query);
    }
}
