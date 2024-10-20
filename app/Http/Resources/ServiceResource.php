<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{

    public function toArray($request)
    {
        $images = [];
        if ($this->getMedia('project_image')) {
            foreach ($this->getMedia('project_image') as $image) {
                $images[] = url($image->getUrl('original'));
            }
        }
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'strategy' => $this->strategy,
            'tags' => ApiBasicResource::collection($this->tags),
            'pdf_file' => $this->getFile() ? url($this->getFile()) : null,
            'image' => end($images) ?? null,
            'images' => $images,
        ];
    }
}
