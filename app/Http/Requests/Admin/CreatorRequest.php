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
            'f_name'=>"required|string|min:2",
            'l_name'=>"required|string|min:2",
            'phone_code'=>"required",
            'country_id'=>"required",
            'city_id'=>"required",
            'gender'=>"required",
            'birth_of_date'=>"required",
            'method_of_filming'=>"required",
            'filming_locations'=>"required|array",
            'filming_locations.*'=>"string",
            'categories'=>"required|array",
            'categories.*'=>"string",
            'price'=>"required|numeric",
            'followers_num'=>'required|numeric',
            'instagram'=>'nullable',
            'twitter'=>'nullable',
            'snapchat'=>'nullable',
            'linkedin'=>'nullable',
            'nationality'=>'nullable',
            'blocked'=>'required|in:0,1',

        ];
        if (!$this->isMethod('PUT')) {
            $rules['email']="required|unique:users,email";
            $rules['avatar'] = 'nullable|image|max:10000';
            $rules['password'] = 'required|min:8|max:25';
            $rules['phone'] = 'required|unique:users,phone';
        }else{
            $rules['email']="required|unique:users,email,".$this->creator?->id;
            $rules['avatar'] = 'nullable|image|max:10000';
            $rules['password'] = 'nullable|min:8|max:25';
            $rules['phone'] = "required|unique:users,phone,".$this->creator?->id;


        }

        return $rules;

    }
}
