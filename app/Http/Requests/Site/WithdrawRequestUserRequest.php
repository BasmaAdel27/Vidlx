<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;

class WithdrawRequestUserRequest extends FormRequest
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
            'withdraw_type' => 'required', // Withdraw type is always required
        ];

        if ($this->withdraw_type == 'bank_transfer') {
            $rules['country'] = 'required';
            $rules['account_name'] = 'required|string|min:2';
            $rules['account_number'] = 'required';
            $rules['swift'] = 'required';
            $rules['amount'] = "required|numeric|regex:/^\d+$/";
        }

        if ($this->withdraw_type == 'spaceRemit') {
            $rules['email'] = 'required|email:rfc,dns';
            $rules['amount1'] = "required|numeric|regex:/^\d+$/";
        }

        if ($this->withdraw_type == 'cryptocurrencies') {
            $rules['network'] = 'required';
            $rules['wallet_title'] = 'required';
            $rules['amount2'] = "required|numeric|regex:/^\d+$/";
        }

        return $rules;
    }

    public function messages():array
    {
        return [
            'amount.required' => 'حقل المبلغ مطلوب.',
            'amount.numeric' => 'يجب أن يكون المبلغ رقماً صحيحاً.',
            'amount.regex' => 'يجب أن يكون المبلغ رقماً صحيحاً بدون كسور.',
            'amount1.required' => 'حقل المبلغ مطلوب.',
            'amount1.numeric' => 'يجب أن يكون المبلغ رقماً صحيحاً.',
            'amount1.regex' => 'يجب أن يكون المبلغ رقماً صحيحاً بدون كسور.',
            'amount2.required' => 'حقل المبلغ مطلوب.',
            'amount2.numeric' => 'يجب أن يكون المبلغ رقماً صحيحاً.',
            'amount2.regex' => 'يجب أن يكون المبلغ رقماً صحيحاً بدون كسور.',

            'withdraw_type.required' => 'يرجى اختيار نوع السحب.',

            'country.required' => 'حقل الدولة مطلوب لتحويلات البنك.',
            'account_name.required' => 'اسم الحساب مطلوب.',
            'account_name.string' => 'يجب أن يكون اسم الحساب نصاً صالحاً.',
            'account_name.min' => 'يجب ألا يقل اسم الحساب عن حرفين.',
            'account_number.required' => 'رقم الحساب مطلوب.',
            'swift.required' => 'رمز السويفت مطلوب.',

            'email.required' => 'حقل البريد الإلكتروني مطلوب.',
            'email.email' => 'يجب أن يكون البريد الإلكتروني عنواناً صالحاً.',

            'network.required' => 'حقل الشبكة مطلوب.',
            'wallet_title.required' => 'عنوان المحفظة مطلوب.',
        ];    }
}
