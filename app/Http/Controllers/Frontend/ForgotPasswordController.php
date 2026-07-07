<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{

    public function index()
    {
        return view('frontend.auth.forgot-password');
    }


    /* SEND OTP */

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $otp = rand(100000,999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => $otp,
                'created_at' => Carbon::now()
            ]
        );

        /* Send Email */

        Mail::raw("Your OTP is : ".$otp,function($message) use ($request){
            $message->to($request->email)
                    ->subject("Password Reset OTP");
        });

        session(['reset_email' => $request->email]);

        return response()->json([
            'success'=>true,
            'message'=>"OTP sent successfully"
        ]);
    }



    /* VERIFY OTP */

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp'=>'required'
        ]);

        $email = session('reset_email');

        $record = DB::table('password_reset_tokens')
            ->where('email',$email)
            ->where('token',$request->otp)
            ->first();

        if(!$record)
        {
            return response()->json([
                'success'=>false,
                'message'=>"Invalid OTP"
            ]);
        }

        return response()->json([
            'success'=>true
        ]);
    }



    /* RESET PASSWORD */

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password'=>'required|min:6|confirmed'
        ]);

        $email = session('reset_email');

        $user = User::where('email',$email)->first();

        $user->password = Hash::make($request->password);
        $user->save();

        DB::table('password_reset_tokens')
            ->where('email',$email)
            ->delete();

        session()->forget('reset_email');

        return response()->json([
            'success'=>true,
            'message'=>"Password reset successfully"
        ]);
    }

}