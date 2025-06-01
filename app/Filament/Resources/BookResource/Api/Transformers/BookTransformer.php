<?php

namespace App\Filament\Resources\BookResource\Api\Transformers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Book $resource
 */
class BookTransformer extends JsonResource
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
