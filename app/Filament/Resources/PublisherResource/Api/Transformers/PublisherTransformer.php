<?php

namespace App\Filament\Resources\PublisherResource\Api\Transformers;

use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Publisher $resource
 */
class PublisherTransformer extends JsonResource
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
