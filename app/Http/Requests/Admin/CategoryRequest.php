<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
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
        $rules = [
            'status' => 'required|in:0,1',
            'category_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10000',
        ];

        foreach (config('translatable.locales') as $locale) {
            $rules["$locale"] = 'required|array';
            $rules["$locale.name"] = 'required|string|unique:category_translations,name,' . @$this->category?->id . ',category_id';
        }

        return $rules;
    }
}
