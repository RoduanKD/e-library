<?php

namespace App\Filament\Resources\AuthorResource\Api\Handlers;

use App\Filament\Resources\AuthorResource;
use App\Filament\Resources\AuthorResource\Api\Transformers\AuthorTransformer;
use App\Models\Author;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;

#[Group('Authors')]
class DetailHandler extends Handlers
{
    public static ?string $uri = '/{id}';
    /** @var ?class-string<AuthorResource> */
    public static ?string $resource = AuthorResource::class;

    /**
     * Show Author
     */
    public function handler(Request $request): AuthorTransformer|JsonResponse
    {
        $id = $request->route('id');

        /** @var Builder<Author> $query */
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

        return new AuthorTransformer($query);
    }
}
