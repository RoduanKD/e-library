<?php

namespace App\Filament\Resources\AuthorResource\Api;

use App\Filament\Resources\AuthorResource;
use Rupadana\ApiService\ApiService;

class AuthorApiService extends ApiService
{
    protected static ?string $resource = AuthorResource::class;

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
