<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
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
        $rules= [
            'is_active'=>'required',
            'categories'=>'required'
        ];

        if (!$this->isMethod('PUT')) {
            $rules['video']='required|file|mimes:mp4,avi,mov,wmv,flv,mkv,webm,3gp,ogg';

        }else{
            $rules['video']='nullable|file|mimes:mp4,avi,mov,wmv,flv,mkv,webm,3gp,ogg';



        }

        foreach (config('translatable.locales') as $locale) {
            $rules["$locale"]       = 'required|array';
            $rules["$locale.title"] = 'required|string|unique:gallery_translations,title,' . @$this->gallery?->id  . ',gallery_id';
            $rules["$locale.description"] = 'required|string|unique:gallery_translations,description,' . @$this->gallery?->id  . ',gallery_id';
        }
        return $rules;
    }
}
