<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function rules()
    {
        $rules= [
            'creator_id' => 'required|exists:users,id',
            'product_name' => 'required|max:255|min:3',
            'company_name' => 'nullable|max:255|min:3',
            'product_description' => 'required|max:1000|min:3',
            'product_instructions' => 'nullable|max:255|min:3',
            'video_type' => 'required',
            'add_video_to_creator' => 'nullable|boolean',
            'video_shot' => 'required',
            'video_duration' => 'required',
            'note' => 'nullable|max:255|min:3',
            'product_file' => 'required|file|mimes:jpeg,jpg,png,gif,pdf,docx',
            'product_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
//            'delivery_date' => 'required|date|after:+7 days', // Delivery date should be at least a week ahead
            'payment_method_type'=>'required'
        ];

        return $rules;
    }
    public function messages()
    {

        $messages= [
            'creator_id.required' => 'يجب تحديد معرف المبدع.',
            'creator_id.exists' => 'المبدع الذي تم تحديده غير موجود في النظام.',
            'product_name.required' => 'اسم المنتج مطلوب.',
            'product_name.max' => 'اسم المنتج يجب أن لا يتجاوز 255 حرفًا.',
            'product_name.min' => 'اسم المنتج يجب أن يحتوي على الأقل على 3 أحرف.',
            'company_name.max' => 'اسم الشركة يجب أن لا يتجاوز 255 حرفًا.',
            'company_name.min' => 'اسم الشركة يجب أن يحتوي على الأقل على 3 أحرف.',
            'product_description.required' => 'وصف المنتج مطلوب.',
            'product_description.max' => 'وصف المنتج يجب أن لا يتجاوز 1000 حرف.',
            'product_description.min' => 'وصف المنتج يجب أن يحتوي على الأقل على 3 أحرف.',
            'product_instructions.max' => 'تعليمات المنتج يجب أن لا تتجاوز 255 حرفًا.',
            'product_instructions.min' => 'تعليمات المنتج يجب أن تحتوي على الأقل على 3 أحرف.',
            'video_type.required' => 'يجب تحديد نوع الفيديو.',
           'add_video_to_creator.boolean' => 'يجب أن يكون خيار إضافة الفيديو إلى المبدع صحيحًا أو خاطئًا.',
            'video_shot.required' => 'يجب تحديد ابعاد الفيديو.',
            'video_duration.required' => 'يجب تحديد مدة الفيديو.',
            'note.max' => 'الملاحظة يجب أن لا تتجاوز 255 حرفًا.',
            'note.min' => 'الملاحظة يجب أن تحتوي على الأقل على 3 أحرف.',
            'product_file.required' => 'ملف المنتج مطلوب.',
            'product_file.file' => 'يجب أن يكون الملف عبارة عن ملف صالح.',
            'product_file.mimes' => 'نوع الملف يجب أن يكون من الأنواع التالية: jpeg, jpg, png, gif, pdf, docx.',
            'product_file.max' => 'حجم الملف يجب أن لا يتجاوز 2 ميجابايت.',
            'product_logo.image' => 'الشعار يجب أن يكون صورة.',
            'product_logo.mimes' => 'الشعار يجب أن يكون من الأنواع التالية: jpeg, png, jpg, gif, svg.',
            'product_logo.max' => 'حجم الشعار يجب أن لا يتجاوز 2 ميجابايت.',
            'delivery_date.required' => 'تاريخ التسليم مطلوب.',
            'delivery_date.date' => 'تاريخ التسليم يجب أن يكون تاريخًا صالحًا.',
            'delivery_date.after' => 'تاريخ التسليم يجب أن يكون بعد أسبوع من اليوم.',
        ];

        return $messages;
    }
}
