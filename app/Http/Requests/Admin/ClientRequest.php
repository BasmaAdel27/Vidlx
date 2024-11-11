<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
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
            'f_name'=>"required|string|min:2",
            'l_name'=>"required|string|min:2",
            'phone_code'=>"required",
            'country_id'=>"required",
            'gender'=>"required",
            'birth_of_date'=>"required",
            'blocked'=>'required|in:0,1',

        ];
        if (!$this->isMethod('PUT')) {
            $rules['email']="required|unique:users,email";
            $rules['password'] = 'required|min:8|max:25';
            $rules['phone'] = "required|unique:users,phone";
;
        }else{
            $rules['email']="required|unique:users,email,".$this->client?->id;
            $rules['password'] = 'nullable|min:8|max:25';
            $rules['phone'] ="nullable|max:190|unique:users,phone," . $this->client->id;
;

        }

        return $rules;

    }

}
