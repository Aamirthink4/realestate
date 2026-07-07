<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\LoginOtp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Mail\SendOtpMail;
use Illuminate\Support\Facades\Mail;
use App\Models\UserPlan;
use App\Models\Plan;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('frontend.auth.login');
    }

    public function sendOtp(Request $request)
    {
        logger('SEND OTP REQUEST:', $request->all());

        $request->validate([
            'mobile' => 'required|digits:10',
            'type'   => 'required|in:login,register'
        ]);


        if ($request->type === 'login') {
            $user = User::where('phone', $request->mobile)->first();
            logger('SEND USER DATA:', [
                'id'    => $user->id ?? null,
                'name'  => $user->name ?? null,
                'email' => $user->email ?? null,
                'phone' => $user->phone ?? null,
            ]);
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'msg' => 'This mobile number is not registered. Please sign up to continue.'
                ]);
            }

            $email = $user->email;
            $name  = $user->name;
            logger('USER NAME: ' . $name);
        }

        if ($request->type === 'register') {

            if (User::where('phone', $request->mobile)->exists()) {
                return response()->json([
                    'status' => false,
                    'msg' => 'This mobile number is already registered. Please log in.'
                ]);
            }

            if (User::where('email', $request->email)->exists()) {
                return response()->json([
                    'status' => false,
                    'field'  => 'email',
                    'msg' => 'This email is already registered. Please use another email or login.'
                ]);
            }

            session([
                'register_data' => [
                    'name'     => $request->name,
                    'email'    => $request->email,
                    'password' => bcrypt($request->password),
                    'mobile'   => $request->mobile,
                    'usertype' => $request->usertype,
                ]
            ]);

            logger('REGISTER SESSION SET:', session('register_data'));
            logger('FULL SESSION AFTER SET:', session()->all());

            $email = $request->email;
            $name  = $request->name;
        }

        LoginOtp::where('mobile', $request->mobile)
            ->where('purpose', $request->type)
            ->delete();

        $otp = rand(1000, 9999);

        LoginOtp::create([
            'mobile'     => $request->mobile,
            'otp'        => $otp,
            'purpose'    => $request->type,
            'expires_at' => now()->addMinutes(2),
            'attempts'   => 0,
        ]);

        if ($email) {
            Mail::to($email)->send(new SendOtpMail($otp, $name));
        }

        return response()->json([
            'status' => true,
            'msg' => 'OTP sent successfully'
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'mobile' => 'required|digits:10',
            'otp'    => 'required|digits:4',
            'type'   => 'required|in:login,register'
        ]);

        $loginOtp = LoginOtp::where([
            'mobile'  => $request->mobile,
            'purpose' => $request->type,
        ])->latest()->first();

        if (!$loginOtp) {
            return response()->json([
                'status' => false,
                'msg' => 'OTP expired. Please resend OTP.'
            ]);
        }

        if (now()->greaterThan($loginOtp->expires_at)) {
            $loginOtp->delete();

            return response()->json([
                'status' => false,
                'msg' => 'OTP expired. Please resend OTP.'
            ]);
        }

        if ($loginOtp->attempts >= 3) {
            $loginOtp->delete();

            return response()->json([
                'status' => false,
                'msg' => 'OTP attempts exceeded. Please resend OTP.'
            ]);
        }

        // if ($loginOtp->otp !== $request->otp) {
        //     $loginOtp->increment('attempts');

        //     return response()->json([
        //         'status' => false,
        //         'msg' => 'Invalid OTP'
        //     ]);
        // }

        if ((int)$loginOtp->otp !== (int)$request->otp) {
            $loginOtp->increment('attempts');

            return response()->json([
                'status' => false,
                'msg' => 'Invalid OTP'
            ]);
        }

        if ($request->type === 'register') {
            logger('VERIFY OTP SESSION register_data:', session('register_data'));
            logger('VERIFY OTP FULL SESSION:', session()->all());


            $data = session('register_data');

            logger('REGISTER_DATA FROM SESSION:', [
                'exists' => $data ? true : false,
                'data'   => $data
            ]);

            if (!$data) {
                logger('❌ REGISTER SESSION MISSING');
                return response()->json([
                    'status' => false,
                    'msg' => 'Registration data missing.'
                ]);
            }

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'phone' => $data['mobile'],
                'user_type' => $data['usertype'],
                'mobile_verified_at' => now()
            ]);

            $alreadyHadFree = UserPlan::where('user_id', $user->id)
                ->whereHas('plan', function ($q) {
                    $q->where('is_free', 1);
                })->exists();

            if (!$alreadyHadFree) {
                $freePlan = Plan::where('is_free', 1)->first();
                if ($freePlan) {
                    UserPlan::create([
                        'user_id'    => $user->id,
                        'plan_id'    => $freePlan->id,
                        'start_date' => now(),
                        'end_date'   => null,
                        'is_active'  => 1
                    ]);
                }
            }

            session()->forget('register_data');
        } else {

            $user = User::where('phone', $request->mobile)->first();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'msg' => 'User not found'
                ]);
            }
        }

        Auth::guard('customer')->login($user);

        $loginOtp->delete();

        return response()->json([
            'status' => true,
            'redirect' => route('customer.dashboard')
        ]);
    }


    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.login');
    }
}
