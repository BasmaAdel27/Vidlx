<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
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

            'is_active'=>'required|in:0,1',

        ];
        if (!$this->isMethod('PUT')) {
            $rules['service_image'] = 'nullable|image|max:10000';
        }else{
            $rules['service_image'] = 'nullable|image|max:10000';

        }
        foreach (config('translatable.locales') as $locale) {
            $rules["$locale"]       = 'required|array';
            $rules["$locale.title"] = 'required|string|unique:service_translations,title,' . @$this->service?->id  . ',service_id';
            $rules["$locale.description"] = 'required|string';
        }

        return $rules;
    }
}
