<?php

namespace App\Filament\Resources\PublisherResource\Api\Handlers;

use App\Filament\Resources\PublisherResource;
use App\Filament\Resources\PublisherResource\Api\Requests\CreatePublisherRequest;
use App\Models\Publisher;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Rupadana\ApiService\Http\Handlers;

#[Group('Publishers')]
class CreateHandler extends Handlers
{
    public static ?string $uri = '/';
    /** @var ?class-string<PublisherResource> */
    public static ?string $resource = PublisherResource::class;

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
     * Create Publisher
     */
    public function handler(CreatePublisherRequest $request): JsonResponse
    {
        /** @var Publisher $model */
        $model = new (static::getModel());

        $model->fill($request->validated());

        $model->save();

        return static::sendSuccessResponse($model, 'Successfully Create Resource');
    }
}
