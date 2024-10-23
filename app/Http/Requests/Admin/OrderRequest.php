<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_video' => 'nullable|file|mimes:mp4,avi,mov,wmv,flv,mkv,webm,3gp,ogg',
            'status'=>'required'
        ];
    }
}
