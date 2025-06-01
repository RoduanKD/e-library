<?php

namespace App\Filament\Resources\PublisherResource\Api;

use App\Filament\Resources\PublisherResource;
use Rupadana\ApiService\ApiService;

class PublisherApiService extends ApiService
{
    protected static ?string $resource = PublisherResource::class;

    /**
     * @return class-string[]
     */
    public static function handlers(): array
    {
        return [
            Handlers\CreateHandler::class,
            Handlers\UpdateHandler::class,
            Handlers\DeleteHandler::class,
            Handlers\PaginationHandler::class,
            Handlers\DetailHandler::class,
        ];

    }
}
