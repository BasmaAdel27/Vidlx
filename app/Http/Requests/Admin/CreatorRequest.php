<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CreatorRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        $rules= [
            'name'=>"required|string|min:2",
            'phone'=>"required|numeric|min:6",
            'phone_code'=>"required",
            'country_id'=>"required",
            'city_id'=>"required",
            'gender'=>"required",
            'birth_of_date'=>"required",
            'method_of_filming'=>"required",
            'filming_locations'=>"required|array",
            'filming_locations.*'=>"string",
            'price'=>"required|numeric",
            'followers_num'=>'required|numeric',
            'specialization'=>'required',
            'instagram'=>'nullable',
            'twitter'=>'nullable',
            'snapchat'=>'nullable',
            'linkedin'=>'nullable',
            'is_active'=>'required|in:0,1',

        ];
        if (!$this->isMethod('PUT')) {
            $rules['email']="required|unique:users,email";
            $rules['avatar'] = 'nullable|image|max:10000';

        }else{
            $rules['email']="required|unique:users,email,".$this->user?->id;
            $rules['avatar'] = 'nullable|image|max:10000';
        }
        return $rules;

    }
}
