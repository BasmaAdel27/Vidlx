<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;

class CreatorRegisterRequest extends FormRequest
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
            'country_id'=>"required",
            'city_id'=>"required",
            'gender'=>"required",
            'address'=>"required|string",
            'birth_of_date'=>"required",
            'method_of_filming'=>"required",
            'filming_locations'=>"required|array",
            'filming_locations.*'=>"string",
            'categories'=>"required|array",
            'categories.*'=>"string",
            'price'=>"required|numeric|gt:0|lt:500",
            'instagram'=>'nullable|url',
            'twitter'=>'nullable|url',
            'snapchat'=>'nullable|url',
            'linkedin'=>'nullable|url',
            'facebook'=>'nullable|url',
            'tiktok'=>'nullable|url',
            'nationality'=>'required',
            'accept_gifts'=>'nullable',
            'video' => 'required|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime,video/x-matroska,video/x-msvideo,video/x-flv,video/3gpp,video/3gpp2,video/x-ms-wmv,video/webm,video/ogg', // 100MB
            'bio'=>'required|string'

        ];
        return $rules;
    }

    public function messages()
    {
        $messages = [

            'country_id.required' => 'يرجى اختيار الدولة.',
            'city_id.required' => 'يرجى اختيار المدينة.',
            'gender.required' => 'يرجى تحديد الجنس.',
            'address.required' => 'يرجى تحديد العنوان.',
            'address.string' => 'العنوان يجب أن يكون نصاً.',
            'bio.required' => 'يرجى إدخال النبذة الشخصية.',
            'bio.string' => 'يجب أن تكون النبذة الشخصية عبارة عن نص.',

            'birth_of_date.required' => 'يرجى إدخال تاريخ الميلاد.',

            'method_of_filming.required' => 'يرجى تحديد طريقة التصوير.',

            'filming_locations.required' => 'يرجى اختيار أماكن التصوير.',
            'filming_locations.array' => 'أماكن التصوير يجب أن تكون في صيغة قائمة.',
            'filming_locations.*.string' => 'كل مكان تصوير يجب أن يكون نصاً.',

            'categories.required' => 'يرجى اختيار المواضيع المفضلة للعمل.',
            'categories.array' => 'المواضيع المفضلة يجب أن تكون في صيغة قائمة.',
            'categories.*.string' => 'كل موضوع يجب أن يكون نصاً.',

            'price.required' => 'يرجى إدخال سعر الفيديو.',
            'price.numeric' => 'السعر يجب أن يكون رقماً.',

            'video.required' => 'يرجى تحميل ملف الفيديو.',
            'video.file' => 'الملف الذي تم تحميله يجب أن يكون ملف فيديو صالحاً.',
            'video.mimes' => 'صيغة الفيديو غير مدعومة. يرجى اختيار ملف بصيغة: mp4, avi, mov, wmv, flv, mkv, webm, 3gp, أو ogg.',
            'publish_video.required' => 'الحقل مطلوب',

            'instagram.url' => 'رابط إنستغرام يجب أن يكون رابطاً صحيحاً.',
            'twitter.url' => 'رابط تويتر يجب أن يكون رابطاً صحيحاً.',
            'snapchat.url' => 'رابط سناب شات يجب أن يكون رابطاً صحيحاً.',
            'facebook.url' => 'رابط فيسبوك يجب أن يكون رابطاً صحيحاً.',
            'tiktok.url' => 'رابط تيك توك يجب أن يكون رابطاً صحيحاً.',
            'linkedin.url' => 'رابط لينكدإن يجب أن يكون رابطاً صحيحاً.',
            'nationality.string' => 'الجنسية يجب أن تكون نصاً.',
            'nationality.required' =>' الجنسية مطلوبه'
        ];
            return $messages;
    }
}
