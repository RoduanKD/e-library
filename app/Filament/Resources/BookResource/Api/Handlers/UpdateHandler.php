<?php

namespace App\Filament\Resources\BookResource\Api\Handlers;

use App\Filament\Resources\BookResource;
use App\Filament\Resources\BookResource\Api\Requests\UpdateBookRequest;
use App\Models\Book;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Rupadana\ApiService\Http\Handlers;

#[Group('Books')]
class UpdateHandler extends Handlers
{
    public static ?string $uri = '/{id}';
    /** @var ?class-string<BookResource> */
    public static ?string $resource = BookResource::class;

    public static function getMethod(): string
    {
        return Handlers::PUT;
    }

    public static function getModel(): string
    {
        assert(static::$resource !== null);

        return static::$resource::getModel();
    }

    /**
     * @return string[]
     */
    public static function getRouteMiddleware(): array
    {
        /** @var string[] $middlewares */
        $middlewares = parent::getRouteMiddleware();
        $middlewares[] = 'role:super_admin';

        return $middlewares;
    }

    /**
     * Update Book
     */
    public function handler(UpdateBookRequest $request): JsonResponse
    {
        $id = $request->route('id');

        /** @var class-string<Book> $modelClass */
        $modelClass = static::getModel();

        $model = $modelClass::find($id);

        if (! $model) {
            return static::sendNotFoundResponse();
        }

        $model->fill($request->validated());

        $model->save();

        return static::sendSuccessResponse($model, 'Successfully Update Resource');
    }
}
