<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\CreatorRegisterRequest;
use App\Http\Requests\Site\UserRegisterRequest;
use App\Mail\OTPMail;
use App\Models\Category\Category;
use App\Models\Country\Country;
use App\Models\Creator;
use App\Models\FilmingLocation\FilmingLocation;
use App\Models\Gallery\Gallery;
use App\Models\Setting;
use App\Models\User;
use App\Services\WhatsappService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function registerType()
    {
        $description_creator = Setting::where('key', 'description_for_creator')->first();
        $description_user = Setting::where('key', 'description_for_client')->first();
        return view('front.auth.register-type', compact('description_creator', 'description_user'));
    }

    public function showRegisterUser()
    {
        return view('front.auth.register-user');
    }

    public function showRegisterCreator()
    {
        return view('front.auth.register-creator');
    }


    public function UserRegister(UserRegisterRequest $request)
    {

        $data = collect($request->validated())->except(['password'])->toArray();
        if (isset($data['phone'])) {
            $data['phone'] = str_replace(' ', '', $data['phone']);
        }
        $user = User::create($data);
        $user->update([
            'password' => bcrypt($request->password),
            'otp' => random_int(100000, 999999),
        ]);
        session(['user_id' => $user->id]);
        $name = $user->name;
        $otp = $user->otp;
        $email = $user->email;
        $phone = str_replace(' ', '', ltrim($user->phone, '+'));
        $otp_message = Setting::where('key', 'otp_message')->first();
        $msg = $otp_message->value;

        try {
            Mail::to($email)->send(new OTPMail($otp, $name, $msg));
        } catch (\Exception $e) {
//            return redirect()->back()->with('error', 'حدث خطأ ما');
        }
        try {
            WhatsappService::sendMessage($phone, $otp_message->value . ' ' . $user->otp);
        } catch (\Exception $e) {
//            return redirect()->back()->with('error', 'حدث خطأ ما');
        }
        return view('front.auth.verification-code', compact('user'));
    }


    public function verificationCode()
    {
        $user = User::find(session('user_id'));
        if (!$user) {
            return redirect()->route('show.login');
        }
        return view('front.auth.verification-code', compact('user'));
    }


    public function checkOtp(Request $request)
    {
        $user = User::find(session('user_id'));
        if (!$user) {
            return redirect()->route('show.login');
        }
        if ($request->otp != $user->otp) {
            $errorMessage = 'رمز التحقق الذي تم إدخاله خاطئ، يمكنك إعادة الإرسال مرة أخرى.';
            return view('front.auth.verification-code', compact('user', 'errorMessage'));
        }

        $user->update([
            'email_verified_at' => Carbon::now(),
            'otp' => null,
        ]);

        if ($user->type == 'creator') {
            session(['user_id' => $user->id]);
            return redirect()->route('register-additional');
        }

        session()->forget('user_id');
        return redirect()->route('show.login');
    }


    public function additionalRegister()
    {
        $user = User::find(session('user_id'));
        $countries = Country::with('translations')->whereHas('cities')->get();
        $categories = Category::with('translations')->where('status', true)->get();
        $filming_locations = FilmingLocation::with('translations')->where('status', true)->get();

        if (!$user) {
            return redirect()->route('show.login');
        }
        return view('front.auth.register-additional', compact('user', 'filming_locations', 'countries', 'categories'));
    }


    public function resendOtp()
    {
        $user = User::find(session('user_id'));
        if (!$user) {
            return redirect()->route('show.login');
        }
        $user->otp = random_int(100000, 999999);
        $user->save();
        $phone = str_replace(' ', '', ltrim($user->phone, '+'));
        $name = $user->name;
        $otp = $user->otp;
        $email = $user->email;
        $otp_message = Setting::where('key', 'otp_message')->first();
        $msg = $otp_message->value;
        try {
            Mail::to($email)->send(new OTPMail($otp, $name, $msg));
        } catch (\Exception $e) {
            //
        }
        try {
            WhatsappService::sendMessage($phone, $msg . ' ' . $user->otp);

        } catch (\Exception $e) {
            //
        }
        $errorMessage = '';
        return view('front.auth.verification-code', compact('user', 'errorMessage'));
    }

    public function showLogin()
    {
        return view('front.auth.login');
    }


    public function login(Request $request)
    {
        // Validate input fields
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8',
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'email.exists' => 'البريد الإلكتروني غير مسجل.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.min' => 'يجب أن تتكون كلمة المرور من 8 أحرف على الأقل.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Retrieve user by email
        $user = User::where('email', $request->email)->first();
        session(['user_id' => $user->id]);
        if (!$user) {
            return redirect()->route('show.login');
        }
        if ($user->otp != null) {
            session(['user_id' => $user->id]);
            return view('front.auth.verification-code', compact('user'));
        }
        if ($user) {
            // Redirect if account is blocked
            if ($user->blocked) {
                return redirect()->back()->withErrors(['login_error' => 'لفد تم حظر حسابك.']);
            }
            $creator = Creator::where('user_id', $user->id)->first();
            if ($user->type == 'creator' && !$creator) {
                session(['user_id' => $user->id]);
                return redirect()->route('register-additional');
            }

            // Redirect based on creator step if user is a creator
            if ($user->type === 'creator') {
                switch ($user->creator?->step) {
                    case 1 :
                        $countries = Country::with('translations')->whereHas('cities')->get();
                        $categories = Category::with('translations')->where('status', true)->get();
                        $filming_locations = FilmingLocation::with('translations')->where('status', true)->get();

                        return view('front.auth.register-additional', compact('creator', 'categories', 'filming_locations', 'countries'));

                    case 2 :
                        return view('front.auth.processing-message');
                    case 4 :
                        session(['user_id' => $user->id]);
                        return view('front.auth.update_video');
                }
                // If OTP is required, redirect to verification code page

            }
        }

        // Attempt authentication with credentials
        if (Auth::attempt($request->only('email', 'password'))) {
            // Redirect user based on type
            if ($user->hasRole('superadmin') || $user->hasRole('admin') || $user->hasRole('editor')) {
                return redirect()->route('admin.index');
            }

            return $this->redirectUserByType(Auth::user());
        }
        // Return error if authentication fails
        return redirect()->back()->withErrors(['login_error' => 'بيانات الاعتماد غير صحيحة']);
    }

    /**
     * Redirects user based on their type and other attributes.
     */
    protected function redirectUserByType($user)
    {
        switch ($user->type) {
            case 'client':
                return redirect()->route('home');
            case 'creator':
                if ($user->creator->step === 3) {
                    return redirect()->route('home');
                }
                break;
        }

        // Default redirect or error for unexpected cases
        return redirect()->back()->withErrors(['login_error' => 'بيانات الاعتماد غير صحيحة']);
    }

    public function CreatorRegister(CreatorRegisterRequest $request)
    {
        $data = $request->validated();
        $user = User::find(session('user_id'));
        if (!$user) {
            return redirect()->route('show.login');
        }
        $user->update([
            'country_id' => $data['country_id'],
            'city_id' => $data['city_id'],
            'gender' => $data['gender'],
            'nationality' => $data['nationality'],
            'birth_of_date' => $data['birth_of_date'],
            'bio' => $data['bio']
        ]);
        $user->assignRole('creator');
        session(['user_id' => $user->id]);
        $acceptGifts = $request->has('accept_gifts');
        $creator = Creator::updateOrCreate(
            ['user_id' => $user->id], // Condition to find creator
            [
                'step' => 1, // Step is updated only on create
                'method_of_filming' => $data['method_of_filming'],
                'price' => $data['price'],
                'address' => $data['address'],
                'accept_gifts' => $acceptGifts,
                'instagram' => $data['instagram'],
                'twitter' => $data['twitter'],
                'snapchat' => $data['snapchat'],
                'linkedin' => $data['linkedin'],
                'facebook' => $data['facebook'],
                'tiktok' => $data['tiktok'],
                'filming_locations' => json_encode($request->input('filming_locations')),
                'categories' => json_encode($request->input('categories')),
            ]
        );
        return response()->json([
            'success' => true,
            'message' => $creator->wasRecentlyCreated ? 'تم إنشاء الحساب بنجاح!' : 'تم تحديث البيانات بنجاح!'
        ]);
    }

    public function uploadCreatorVideo(Request $request)
    {
        $request->validate([
            'video' => 'required|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime,video/x-matroska,video/x-msvideo,video/x-flv,video/3gpp,video/3gpp2,video/x-ms-wmv,video/webm,video/ogg', // 100MB
        ], [

            'video.required' => 'يرجى تحميل ملف الفيديو.',
            'video.file' => 'الملف الذي تم تحميله يجب أن يكون ملف فيديو صالحاً.',
            'video.mimes' => 'صيغة الفيديو غير مدعومة. يرجى اختيار ملف بصيغة: mp4, avi, mov, wmv, flv, mkv, webm, 3gp, أو ogg.',

        ]);

        try {
            $user = User::find(session('user_id'));
            if (!$user) {
                return redirect()->route('show.login');
            }
            $creator = Creator::where('user_id', $user->id)->first();
            if ($request->hasFile('video')) {
                $tempPath = $request->file('video')->store('temp_files');
                $video = $user->addMedia($request->file('video'))->toMediaCollection('videos');
                $creator?->update([
                    'video' => $video->id . '/' . $video->file_name
                ]);
            }
            $publishVideo = $request->has('publish_video');
            $creator?->update([
                'step' => 2,
                'publish_video' => $publishVideo,
            ]);
        } catch (\Exception $e) {
            //
        }
        return view('front.auth.processing-message');

    }

    public function updateVideo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'video' => 'required|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime,video/x-matroska,video/x-msvideo,video/x-flv,video/3gpp,video/3gpp2,video/x-ms-wmv,video/webm,video/ogg', // 100MB
            'publish_video' => 'nullable'
        ], [
            'video.required' => 'يرجى تحميل ملف الفيديو.',
            'video.file' => 'الملف الذي تم تحميله يجب أن يكون ملف فيديو صالحاً.',
            'video.mimes' => 'صيغة الفيديو غير مدعومة. يرجى اختيار ملف بصيغة: mp4, avi, mov, wmv, flv, mkv, webm, 3gp, أو ogg.',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $user = User::find(session('user_id'));
        if (!$user) {
            return redirect()->route('show.login');
        }
        if ($request->hasFile('video')) {
            $user->clearMediaCollection('videos');
            $video = $user->addMedia($request->file('video'))->toMediaCollection('videos');
            $user->creator->update(['video' => $video->id . '/' . $video->file_name]);
        }
        $creator = Creator::where('user_id', $user->id)->first();
        $creator->update([
            'step' => 2
        ]);
        return view('front.auth.processing-message');
    }

    public function editEmail(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'email' => "required|email|unique:users,email," . $user->id,
        ], [
            'email.required' => 'عنوان البريد الإلكتروني مطلوب.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صالح.',
            'email.unique' => 'عنوان البريد الإلكتروني مسجل مسبقاً.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        if (!$user) {
            return redirect()->route('show.login');
        }
        if ($request->email !== $user->email) {
            $user->email = $data['email'];
            $user->otp = random_int(100000, 999999);
            $user->save();

            $name = $user->name;
            $email = $user->email;
            $otp = $user->otp;

            $phone = str_replace(' ', '', ltrim($user->phone, '+'));

            $otp_message = Setting::where('key', 'otp_message')->first();
            $msg = $otp_message->value;

            try {
                Mail::to($email)->send(new OTPMail($otp, $name, $msg));
            } catch (\Exception $exception) {
                //
            }
            try {
                WhatsappService::sendMessage($phone, $otp_message->value . ' ' . $user->otp);
            } catch (\Exception $e) {
                //
            }
            return redirect()->route('verification-code');
        }

        return redirect()->back()->with('error', 'لم يتم تعديل البريد الإلكتروني.');
    }


    public function logout(Request $request)
    {
        // Log out the user
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

}
