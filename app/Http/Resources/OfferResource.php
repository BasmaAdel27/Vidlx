<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OfferResource extends JsonResource
{

    public function toArray($request)
    {
        $images = [];
        if ($this->getMedia('offer_image')) {
            foreach ($this->getMedia('offer_image') as $image) {
                $images[] = url($image->getUrl('original'));
            }
        }
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'price_before' => $this->price_before,
            'price_after' => $this->price_after,
            'image' => end($images) ?? null,
            'images' => $images,
        ];
    }
}
