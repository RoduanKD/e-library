<?php

namespace App\Filament\Resources\AuthorResource\Api\Handlers;

use App\Filament\Resources\AuthorResource;
use App\Models\Author;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;

#[Group('Authors')]
class DeleteHandler extends Handlers
{
    public static ?string $uri = '/{id}';
    /** @var ?class-string<AuthorResource> */
    public static ?string $resource = AuthorResource::class;

    public static function getMethod(): string
    {
        return Handlers::DELETE;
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
     * Delete Author
     */
    public function handler(Request $request): JsonResponse
    {
        $id = $request->route('id');

        /** @var class-string<Author> $modelClass */
        $modelClass = static::getModel();

        $model = $modelClass::find($id);

        if (! $model) {
            return static::sendNotFoundResponse();
        }

        $model->delete();

        return static::sendSuccessResponse($model, 'Successfully Delete Resource');
    }
}
