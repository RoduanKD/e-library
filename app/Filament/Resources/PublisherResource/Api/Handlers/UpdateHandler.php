<?php

namespace App\Filament\Resources\PublisherResource\Api\Handlers;

use App\Filament\Resources\PublisherResource;
use App\Filament\Resources\PublisherResource\Api\Requests\UpdatePublisherRequest;
use App\Models\Publisher;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Rupadana\ApiService\Http\Handlers;

#[Group('Publishers')]
class UpdateHandler extends Handlers
{
    public static ?string $uri = '/{id}';
    /** @var ?class-string<PublisherResource> */
    public static ?string $resource = PublisherResource::class;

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
     * Update Publisher
     */
    public function handler(UpdatePublisherRequest $request): JsonResponse
    {
        $id = $request->route('id');

        /** @var class-string<Publisher> $modelClass */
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
