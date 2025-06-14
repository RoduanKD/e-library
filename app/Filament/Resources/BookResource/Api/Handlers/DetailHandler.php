<?php

namespace App\Filament\Resources\BookResource\Api\Handlers;

use App\Filament\Resources\BookResource;
use App\Filament\Resources\BookResource\Api\Transformers\BookTransformer;
use App\Models\Book;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;

#[Group('Books')]
class DetailHandler extends Handlers
{
    public static ?string $uri = '/{id}';
    /** @var ?class-string<BookResource> */
    public static ?string $resource = BookResource::class;

    /**
     * Show Book
     */
    public function handler(Request $request): BookTransformer|JsonResponse
    {
        $id = $request->route('id');

        /** @var Builder<Book> $query */
        $query = static::getEloquentQuery();

        /** @var string $key */
        $key = static::getKeyName();

        $query = QueryBuilder::for(
            $query->where($key, $id)
        )
            ->with(['author', 'publisher'])
            ->first();

        if (! $query) {
            return static::sendNotFoundResponse();
        }

        return new BookTransformer($query);
    }
}
