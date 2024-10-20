<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TeamResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'position' => $this->position,
            'image' => url($this->image('thumb')),
            'facebook' => $this?->facebook,
            'instagram' => $this?->instagram,
            'linkedin' => $this?->linkedin,
        ];
    }
}
