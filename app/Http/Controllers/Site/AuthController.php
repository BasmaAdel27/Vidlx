<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function showRegister(Request $request)
    {
        $type = 'creator';
        if ($request->type == 'user') {
            $type = 'user';
        }
        return view('front.Auth.register', compact('type'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => "nullable|max:190",
            'phone_code' => 'required',
            'phone' => "nullable|max:190|unique:users,phone",
            'email' => "required|unique:users,email",
            'gender' => "required",
            'password' => "required|min:6|max:190",
            'country_id' => "required|exists:countries,id",
        ]);
        $user = User::create([
            "name" => $request->name,
            'phone_code' => $request->phone_code,
            "phone" => $request->phone,
            "blocked" => 0,
            "email" => $request->email,
            "password" => bcrypt($request->password),
            'gender' => $request->gender,
            'country_id' => $request->country_id,
        ]);


        if ($request->hasFile('avatar')) {
            $avatar = $user->addMedia($request->avatar)->toMediaCollection('avatar');
            $user->update(['avatar' => $avatar->id . '/' . $avatar->file_name]);
        }

        return $this->successResponse(data: UserResource::make($user), code: 201);
    }

    public function login(Request $request)
    {
        // Validate login input
        $request->validate([
            'login' => 'required|string', // can be email or phone
            'password' => 'required|string',
        ]);
        $credentials = $request->only($this->username(), 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;
            return $this->successResponse(data: [
                'user' => UserResource::make($user),
                'token' => $token
            ], code: 201);
        }

        return $this->errorResponse(message: 'The provided credentials do not match our records.', code: 401);

    }

    private function username()
    {
        $login = request()->input('login');
        // Determine if it's an email or phone login
        $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        // Add the field type into the request
        request()->merge([$fieldType => $login]);
        return $fieldType;
    }


    public function logout(Request $request)
    {
        \auth()->user()->tokens()->delete();
        return $this->successResponse(data: [], code: 201);
    }
}
