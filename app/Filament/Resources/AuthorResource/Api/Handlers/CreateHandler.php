<?php

namespace App\Filament\Resources\AuthorResource\Api\Handlers;

use App\Filament\Resources\AuthorResource;
use App\Filament\Resources\AuthorResource\Api\Requests\CreateAuthorRequest;
use App\Models\Author;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Rupadana\ApiService\Http\Handlers;

#[Group('Authors')]
class CreateHandler extends Handlers
{
    public static ?string $uri = '/';
    /** @var ?class-string<AuthorResource> */
    public static ?string $resource = AuthorResource::class;

    public static function getMethod(): string
    {
        return Handlers::POST;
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
     * Create Author
     */
    public function handler(CreateAuthorRequest $request): JsonResponse
    {
        /** @var Author $model */
        $model = new (static::getModel());

        $model->fill($request->validated());

        $model->save();

        return static::sendSuccessResponse($model, 'Successfully Create Resource');
    }
}
