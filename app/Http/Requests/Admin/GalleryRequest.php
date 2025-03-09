<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            $rules['video']='required|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime,video/x-matroska,video/x-msvideo,video/x-flv,video/3gpp,video/3gpp2,video/x-ms-wmv,video/webm,video/ogg';// 100MB


        }else{
            $rules['video']='nullable|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime,video/x-matroska,video/x-msvideo,video/x-flv,video/3gpp,video/3gpp2,video/x-ms-wmv,video/webm,video/ogg';



        }


        foreach (config('translatable.locales') as $locale) {
            $rules["$locale"]       = 'required|array';
            $rules["$locale.title"] = 'required|string|unique:gallery_translations,title,' . @$this->gallery?->id  . ',gallery_id';
            $rules["$locale.description"] = 'required|string|unique:gallery_translations,description,' . @$this->gallery?->id  . ',gallery_id';
        }
        return $rules;
    }
}
