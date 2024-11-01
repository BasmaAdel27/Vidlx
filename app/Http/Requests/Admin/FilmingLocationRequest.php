<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FilmingLocationRequest extends FormRequest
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

            'status'=>'required|in:0,1',

        ];

        foreach (config('translatable.locales') as $locale) {
            $rules["$locale"]       = 'required|array';
            $rules["$locale.name"] = 'required|string|unique:filming_location_translations,name,' . @$this->filming_location?->id  . ',filming_location_id';
        }

        return $rules;

    }
}
