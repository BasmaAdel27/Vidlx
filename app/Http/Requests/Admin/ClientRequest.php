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
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:20', 'regex:/^[a-zA-Z\s]+$/'],
            'blocked' => 'required|in:0,1',
        ];
        if (!$this->isMethod('PUT')) {
            $rules['email'] = "required|email:rfc,dns|unique:users,email";
            $rules['password'] = 'required|min:8|max:25';
            $rules['phone'] = "required|unique:users,phone";;
        } else {
            $rules['email'] = "required|email:rfc,dns|unique:users,email," . $this->client?->id;
            $rules['password'] = 'nullable|min:8|max:25';
            $rules['phone'] = "nullable|max:190|unique:users,phone," . $this->client->id;;

        }

        return $rules;

    }

}
