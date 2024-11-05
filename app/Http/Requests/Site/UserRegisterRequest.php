<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;

class UserRegisterRequest extends FormRequest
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
            'name'=>"required|string|min:2",
            'type'=>'required',
            'phone'=>"required|unique:users,phone",
            'email'=>"required|unique:users,email",
            'password'=>"required|min:8"
        ];
        return $rules;
    }


    public function messages(): array
    {
        return [
            'name.required' => 'حقل الاسم مطلوب.',
            'name.string' => 'يجب أن يكون الاسم نصاً.',
            'name.min' => 'يجب أن يكون الاسم على الأقل 2 حرفاً.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.unique' => 'رقم الهاتف مسجل مسبقاً.',
            'email.required' => 'عنوان البريد الإلكتروني مطلوب.',
            'email.unique' => 'عنوان البريد الإلكتروني مسجل مسبقاً.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.min' => 'يجب أن تكون كلمة المرور على الأقل 8 أحرف.',
        ];
    }

}
