<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Mail\ResetPasswordMail;
use App\Models\PasswordReset;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordController extends Controller
{
    public function index()
    {
        return view('user.passwordResetForm');
    }

    public function sendResetLink(ResetPasswordRequest $request){

        try {

            $user = User::where('email', $request->email)->first();

            $password = new PasswordReset;
                $password->email = $user->email;
                $password->token = Str::random(60);
                $password->ip_address = $request->ip();
                $password->user_agent = $request->header('User-Agent');
                $password->created_at = now();
                $token = $password->token;
            Mail::to($user->email)->send(new ResetPasswordMail($token));
            $password->save();
            return redirect()->back()->with('message', 'Reset link sent to your email');

        }catch (\Exception $e) {
            return redirect()->back()->with('message', $e->getMessage());
        }
        

    }

    public function resetPasswordForm($token)
    {   
        $checkToken = PasswordReset::where('token', $token)->first();
        if(!$checkToken){
            return redirect()->route('login')->with('message', 'Invalid token');
        }
        return view('user.reset-Password', ['token' => $token]);

    }

    public function resetPassword(Request $request)
    {
        try{
            $password = PasswordReset::where('token', $request->token)->where('email', $request->email)->first();
            if ($password) {

            if($password->ip_address != $request->ip() || $password->user_agent != $request->header('User-Agent')){
                return redirect()->back()->with('message', '1 Invalid token or email');
                }

                $user = User::where('email', $request->email)->first();
                $user->password = Hash::make($request->password);
                $user->save();
                PasswordReset::where('token', $request->token)->where('email', $request->email)->delete();
                return redirect()->route('login')->with('message', 'Password reset successful');
            } else {
                return redirect()->back()->with('message', '2 Invalid token or email');
            }
        }catch (\Exception $e) {

            return redirect()->back()->with('message failed', $e->getMessage());

        }
        

    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed',
        ]);

        $user = $request->user();

        if (Hash::check($request->current_password, $user->password)) {
            $user->password = Hash::make($request->password);
            $user->save();

            return redirect()->back()->with('success', 'Password updated successfully.');
        } else {
            return redirect()->back()->with('error', 'Current password does not match.');
        }

    }
    
}
