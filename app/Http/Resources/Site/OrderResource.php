<?php

namespace App\Http\Resources\Site;

use App\Http\Resources\ApiBasicResource;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user' => ApiBasicResource::make($this->user),
            'creator' => ApiBasicResource::make($this->creator),
            'product_name' => $this->product_name,
            'product_desc' => $this->product_desc,
            'product_link' => $this->product_link ?? null,
            'product_instructions' => $this->product_instructions ?? null,
            'product_image' => $this->product_img ? url($this->product_img) : null,
            'product_logo' => $this->product_logo ? url($this->product_logo) : null,
            'video_type' => $this->video_type,
            'add_video_to_creator' => (boolean)$this->add_video_to_creator,
            'video_shot' => $this->video_shot,
            'scene_details' => $this->scene_details,
            'note' => $this->note,

            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}
