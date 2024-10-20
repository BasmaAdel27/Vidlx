<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CountryRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        $rules= [
            'phone_code'=>'required',
            'emoji'=>'nullable'
        ];
        foreach (config('translatable.locales') as $locale) {
            $rules["$locale"]       = 'required|array';
            $rules["$locale.name"] = 'required|string|unique:country_translations,name,' . @$this->country?->id  . ',country_id';
        }
        return $rules;
    }
}
