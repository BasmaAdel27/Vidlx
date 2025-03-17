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
            'name' => ['required', 'string','min:2','max:20', 'regex:/^[a-zA-Z\s]+$/'],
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
            'instagram'=>'nullable',
            'twitter'=>'nullable',
            'snapchat'=>'nullable',
            'facebook'=>'nullable',
            'tiktok'=>'nullable',
            'linkedin'=>'nullable',
            'nationality'=>'nullable',
            'blocked'=>'required|in:0,1',
            'accept_gifts'=>'required|in:0,1',
            'address'=>'required|string'

        ];
        if (!$this->isMethod('PUT')) {
            $rules['email']="required|email:rfc,dns|unique:users,email";
            $rules['avatar'] = 'nullable|image|max:10000';
            $rules['password'] = 'required|min:8|max:25';
            $rules['phone'] = 'required|unique:users,phone';
        }else{
            $rules['email']="required|email:rfc,dns|unique:users,email,".$this->creator?->id;
            $rules['avatar'] = 'nullable|image|max:10000';
            $rules['password'] = 'nullable|min:8|max:25';
            $rules['phone'] = "required|unique:users,phone,".$this->creator?->id;


        }

        return $rules;

    }
}
