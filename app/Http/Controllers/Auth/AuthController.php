<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(){
        return view('auth.login');
    }
    public function loginReq(Request $request){

        $request->validate([
            'email' => 'required',
            'password' => 'required|min:6',
        ]);

        $request->email = $request->email;
        $credentials = [
            'email' => $request->email,
            'password' => $request->password
        ];

        try {
            if (Auth::attempt($credentials, $request->remember)) {
                $user = Auth::user();

                $user->update([
                    'last_seen' => Carbon::now(),
                    'last_login' => Carbon::now(),
                ]);

                return response()->json([
                    'success' => true,
                    'redirect_url' => '/',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials, please try again.',
            ], 401);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection error: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function logout(Request $request){

        Auth::logout();
        return  redirect('/');
        return response()->json(['message' => 'Logged out successfully'], 200);
    }
    public function forgetPassword(){
        return view('auth.forgetpassword');
    }
    public function forgetPasswordReq(){

    }
}
