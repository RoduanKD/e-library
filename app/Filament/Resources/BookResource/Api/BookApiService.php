<?php

namespace App\Filament\Resources\BookResource\Api;

use App\Filament\Resources\BookResource;
use Rupadana\ApiService\ApiService;

class BookApiService extends ApiService
{
    protected static ?string $resource = BookResource::class;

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
