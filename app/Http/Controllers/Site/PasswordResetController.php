<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Mail\OTPMail;
use App\Models\User;
use App\Services\WhatsappService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function showResetRequestForm()
    {
        return view('front.auth.passwords.email');

    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $otp = random_int(100000, 999999);

        // send otp mail to user
        $user = User::where('email', $request->email)->first();
        $user->update([
            'otp' => $otp,
        ]);
        session(['email' => $request->email]);
        $name = $user->name;
        $otp = $user->otp;
        $email = $request->email;
        $msg = 'رمز التحقق الخاص بك لمنصه vidlx هو ';
        try {
            Mail::to($email)->send(new OTPMail($otp, $name, $msg));
        } catch (\Exception $e) {
            //
        }
        $$phone = str_replace(' ', '', ltrim($user->phone, '+'));
        try {
            WhatsappService::sendMessage($phone, $msg . $user->otp);
        } catch (\Exception $e) {
            //
        }

        return redirect()->route('site.password.verify');
    }


    public function showVerifyOtpForm()
    {
        $email = session('email');

        if (!$email) {
            return redirect()->route('site.password.request');
        }

        return view('front.auth.passwords.verification_otp', ['email' => $email]);
    }


    public function checkOtp(Request $request)
    {
        $user = User::where('email', session('email'))->first();

        $email = session('email');
        if (!$user || $request->otp != $user->otp) {
            $errorMessage = 'رمز التحقق الذي تم إدخاله خاطئ، يمكنك إعادة الإرسال مرة أخرى.';
            return view('front.auth.passwords.verification_otp', compact('email', 'errorMessage'));
        }

        return redirect()->route('site.password.change');
    }


    public function ResendOtp()
    {
        $user = User::where('email', session('email'))->first();
        if (!$user) {
            return redirect()->route('site.password.request');
        }
        $user->otp = random_int(100000, 999999);
        $user->save();
        $name = $user->name;
        $otp = $user->otp;
        $email = $user->email;
        $msg = 'رمز التحقق الخاص بك لمنصه vidlx هو ';
        try {
            Mail::to($email)->send(new OTPMail($otp, $name, $msg));
        } catch (\Exception $e) {
            //
        }
        $phone = str_replace(' ', '', ltrim($user->phone, '+'));
        try {
            WhatsappService::sendMessage($phone, $msg . $user->otp);
        } catch (\Exception $e) {
            //
        }
        $errorMessage = '';
        return view('front.auth.passwords.verification_otp', compact('user', 'errorMessage'));
    }


    public function showChangePassword(Request $request)
    {
        $email = session('email');

        if (!$email) {
            return redirect()->route('site.password.request');
        }
        return view('front.auth.passwords.new_password');

    }


    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => [
                'required',
                'string',
                'min:8', // Minimum length
//                'regex:/[A-Z]/', // At least one uppercase letter
//                'regex:/[a-z]/', // At least one lowercase letter
//                'regex:/[0-9]/', // At least one digit
//                'regex:/[@$!%*?&]/',// At least one special character
                'confirmed'
            ]
        ], [
            'password.required' => 'كلمة المرور مطلوبة',
            'password.string' => 'يجب أن تكون كلمة المرور نصًا',
            'password.min' => 'يجب أن تتكون كلمة المرور من 8 أحرف على الأقل',
            'password.regex' => 'يجب أن تحتوي كلمة المرور على حرف كبير، حرف صغير، رقم، ورمز خاص',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',

        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::where('email', session('email'))->first();

        if (!$user?->otp) {
            return back()->withErrors(['otp' => 'رمز التحقق غير صالح أو منتهي الصلاحية.']);
        }

        // Update the user's password
        $user->update([
            'password' => Hash::make($request->password),
            'otp' => null
        ]);
        session()->forget(['email']);
        return redirect()->route('show.login');
    }
}
