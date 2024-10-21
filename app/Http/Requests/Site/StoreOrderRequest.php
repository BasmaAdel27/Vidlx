<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function rules()
    {
        return [
            'creator_id' => 'required|exists:users,id',
            'product_name' => 'required|max:255|min:3',
            'product_desc' => 'required|max:255|min:3',
            'product_link' => 'nullable|url',
            'product_instructions' => 'nullable|max:255|min:3',
            'video_type' => 'nullable|in:announcement,review,product_show',
            'add_video_to_creator' => 'nullable|boolean',
            'video_shot' => 'nullable|in:landscape,portrait',
            'scene_details' => 'nullable|max:255|min:3',
            'note' => 'nullable|max:255|min:3',
            'product_img' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'product_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }
}
