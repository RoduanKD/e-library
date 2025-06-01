<?php

namespace App\Filament\Resources\AuthorResource\Api\Transformers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Author $resource
 */
class AuthorTransformer extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array{}
     */
    public function toArray(Request $request): array
    {
        return $this->resource->toArray();
    }
}
