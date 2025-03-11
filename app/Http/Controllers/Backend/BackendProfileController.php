<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Models\User;
use Intervention\Image\ImageManager;
use Imagick;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\File\File;
use Hash;

class BackendProfileController extends Controller
{

//    public function __construct()
//    {
//        $this->middleware('can:profile-read',   ['only' => ['show', 'index']]);
//        $this->middleware('can:profile-update',   ['only' => ['edit','update','update_password','update_email']]);
//    }


    public function index(Request $request)
    {
        return view('admin.profile.index');
    }

    public function edit(Request $request)
    {
        return view('admin.profile.edit');
    }

    public function update(Request $request)
    {

        $user = User::where('id', auth()->id())->firstOrFail();
        $max_price = Setting::where('key', 'creator_max_price')->first() ?? 0;
        $min_price = Setting::where('key', 'creator_min_price')->first() ?? 0;
        if ($request->avatar != null) {
            $avatar = $user->addMediaFromBase64($request->avatar)->toMediaCollection('avatar');
            $user->update(['avatar' => $avatar->id . '/' . $avatar->file_name]);
        }
        $request->validate([
            'name' => "required|min:3|max:190",
            'bio' => "nullable|max:10000",
            'price' => "required|numeric|between:$min_price->value,$max_price->value",
        ]);
        $user->update([
            'name' => $request->name,
            'bio' => $request->bio
        ]);
        $user->creator->update([
            'price' => $request->price
        ]);
        toastr()->success('تمت العملية بنجاح');

        return redirect()->back();
    }

    public function base64ToFile($file)
    {

        $fileData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $file));

        // save it to temporary dir first.
        $tmpFilePath = sys_get_temp_dir() . '/' . Str::uuid()->toString();
        file_put_contents($tmpFilePath, $fileData);

        // this just to help us get file info.
        $tmpFile = new File($tmpFilePath);

        $file = new UploadedFile(
            $tmpFile->getPathname(),
            $tmpFile->getFilename(),
            $tmpFile->getMimeType(),
            0,
            true // Mark it as test, since the file isn't from real HTTP POST.
        );

        return $file;
    }


    public function update_password(Request $request)
    {
        $request->validate([
            'old_password' => "required|string|min:8|max:190",
            'password' => [
                'nullable',
                'string',
                'min:8', // Minimum length
//                'regex:/^[a-zA-Z0-9]+$/', // Only letters and numbers
                'confirmed,'
            ]
        ], [
            'password.required' => 'كلمة المرور مطلوبة',
            'password.string' => 'يجب أن تكون كلمة المرور نصًا',
            'password.min' => 'يجب أن تتكون كلمة المرور من 8 أحرف على الأقل',
            'password.regex' => 'يجب أن تحتوي كلمة المرور على حرف كبير، حرف صغير، رقم، ورمز خاص',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',
        ]);
        if (Hash::check($request->old_password, auth()->user()->password)) {
            auth()->user()->update([
                'password' => Hash::make($request->password)
            ]);
            toastr()->success('تم تغيير كلمة المرور بنجاح', 'عملية ناجحة');
            return redirect()->back();
        } else {
            flash()->error('كلمة المرور الحالية التي أدخلتها غير صحيحة', 'عملية غير ناجحة');
            return redirect()->back();
        }
    }

    public function update_email(Request $request)
    {
        $request->validate([
            'old_email' => "required|email",
            'email' => "required|email|confirmed|unique:users,email," . auth()->user()->id
        ]);
        auth()->user()->update([
            'email' => $request->email
        ]);
        toastr()->success('تمت عملية تغيير البريد الالكتروني بنجاح', 'عملية ناجحة');
        return redirect()->back();
    }

    public function update_social(Request $request)
    {
        $request->validate([
            'instagram' => "nullable|url",
            'twitter' => "nullable|url",
            'snapchat' => "nullable|url",
            'tiktok' => "nullable|url",
            'linkedin' => "nullable|url",
            'facebook' => "nullable|url",
        ]);
        auth()->user()->creator->update($request->all());
        toastr()->success('تمت عملية تعديل روابط التواصل الاجتماعي بنجاح', 'عملية ناجحة');
        return redirect()->back();
    }

}
