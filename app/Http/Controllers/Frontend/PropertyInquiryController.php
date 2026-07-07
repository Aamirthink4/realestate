<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\SubscriptionPlan;
use App\Models\UserSubscription;
use App\Models\PropertyInquiry;
use App\Models\Otp;
use Carbon\Carbon;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\PropertyInquiryMail;

class PropertyInquiryController extends Controller
{
    // const FREE_LIMIT = 5;

    // public function store(Request $request)
    // {
    //     Log::info('Inquiry Request Data:', $request->all());
    //     $request->validate([
    //         'property_id' => 'required|exists:properties,id',
    //         'name'        => 'required|string|max:100',
    //         'email'       => 'required|email',
    //         'phone'       => ['required', 'regex:/^[6-9][0-9]{9}$/'],
    //         'message'     => 'required|min:10',
    //     ]);

    //     $count = PropertyInquiry::where('email', $request->email)
    //         ->where('phone', $request->phone)
    //         ->count();


    //     if ($count >= self::FREE_LIMIT) {
    //         session([
    //             'guest_subscription' => [
    //                 'name'  => $request->name,
    //                 'email' => $request->email,
    //                 'phone' => $request->phone,
    //             ]
    //         ]);

    //         return response()->json([
    //             'status' => false,
    //             'limit_reached' => true,
    //             'message' => 'You have used all your free enquiries. Subscribe now to contact unlimited property owners..'
    //         ], 403);
    //     }

    //     $inquiry = PropertyInquiry::create([
    //         'property_id' => $request->property_id,
    //         'seller_id'   => $request->seller_id,
    //         'user_type'   => $request->user_type,
    //         'reason'      => $request->reason,
    //         'name'        => $request->name,
    //         'email'       => $request->email,
    //         'phone'       => $request->phone,
    //         'message'     => $request->message,
    //     ]);

    //     $property = Property::with('user')->find($request->property_id);

    //     if ($property && $property->user && $property->user->email) {
    //         Mail::to($property->user->email)
    //             ->send(new PropertyInquiryMail($inquiry));
    //     }

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Inquiry sent successfully'
    //     ]);

    // }


    public function store(Request $request)
    {
        Log::info('Inquiry Request Data:', $request->all());

        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'name'        => 'required|string|max:100',
            'email'       => 'required|email',
            'phone'       => ['required', 'regex:/^[6-9][0-9]{9}$/'],
            'message'     => 'required|min:10',
        ]);

        // 🔹 STEP 1: Get Free Plan
        $freePlan = SubscriptionPlan::where('name', 'Free')->first();
        Log::info('Free Subscription Plan:', [
            'plan' => $freePlan
        ]);

        if (!$freePlan) {
            return response()->json([
                'status' => false,
                'message' => 'Free plan not configured.'
            ], 500);
        }

        // 🔹 STEP 2: Get user's latest subscription (IMPORTANT FIX)
        $subscription = UserSubscription::where('email', $request->email)
            ->where('phone', $request->phone)
            ->orderByDesc('id')
            ->first();

        Log::info('User Subscription Data:', [
            'email' => $request->email,
            'phone' => $request->phone,
            'subscription' => $subscription
        ]);



        // 🔥 STEP 3: If user never had subscription → give free once
        if (!$subscription) {

            $subscription = UserSubscription::create([
                'email' => $request->email,
                'phone' => $request->phone,
                'subscription_plan_id' => $freePlan->id,
                'used_inquiries' => 0,
                'starts_at' => now(),
                'expires_at' => now()->addDays($freePlan->duration_days),
                'is_active' => 1
            ]);
        }

        // 🔥 STEP 4: If expired → force upgrade
        if ($subscription->expires_at && now()->greaterThan($subscription->expires_at)) {

            return response()->json([
                'status' => false,
                'limit_reached' => true,
                'message' => "Your plan has expired. Please upgrade your plan."
            ], 403);
        }

        // 🔹 STEP 5: Get current plan properly
        $currentPlan = SubscriptionPlan::find($subscription->subscription_plan_id);

        if (!$currentPlan) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid subscription plan.'
            ], 500);
        }

        // 🔥 STEP 6: Check inquiry limit
        if ($subscription->used_inquiries >= $currentPlan->inquiry_limit) {
            session([
                'guest_subscription' => [
                    'email' => $request->email,
                    'phone' => $request->phone,
                ],
            ]);
            return response()->json([
                'status' => false,
                'limit_reached' => true,
                'redirect_url' => route('subscription.plans'),
                'current_plan' => $currentPlan->name,
                'used' => $subscription->used_inquiries,
                'total_limit' => $currentPlan->inquiry_limit,
                'message' => "Your {$currentPlan->name} plan limit is over. Please upgrade your plan."
            ], 403);
        }

        // 🔹 STEP 7: Save Inquiry
        $inquiry = PropertyInquiry::create([
            'property_id' => $request->property_id,
            'seller_id'   => $request->seller_id,
            'user_type'   => $request->user_type,
            'reason'      => $request->reason,
            'name'        => $request->name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'message'     => $request->message,
        ]);

        // 🔹 STEP 8: Increase count safely
        $subscription->increment('used_inquiries');
        $subscription->refresh();

        // 🔹 STEP 9: Send Mail safely
        try {
            $property = Property::with('user')->find($request->property_id);

            if ($property && $property->user && $property->user->email) {
                Mail::to($property->user->email)
                    ->send(new PropertyInquiryMail($inquiry));
            }
        } catch (\Exception $e) {
            Log::error('Mail Error: ' . $e->getMessage());
        }

        return response()->json([
            'status' => true,
            'message' => 'Inquiry sent successfully',
            'current_plan' => $currentPlan->name,
            'used' => $subscription->used_inquiries,
            'remaining' => $currentPlan->inquiry_limit - $subscription->used_inquiries
        ]);
    }


    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
            'email' => 'required|email'
        ]);

        $otp = rand(100000, 999999);

        Otp::updateOrCreate(
            ['phone' => $request->phone],
            [
                'otp' => $otp,
                'expires_at' => now()->addMinutes(5)
            ]
        );

        try {
            Mail::to($request->email)->send(new OtpMail($otp));
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'OTP sent to mobile & email'
        ]);
    }

    public function resend(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
            'email' => 'required|email'
        ]);

        $lastOtp = Otp::where('phone', $request->phone)
            ->where('created_at', '>', now()->subMinute())
            ->first();

        if ($lastOtp) {
            return response()->json([
                'status' => false,
                'message' => 'Please wait before requesting another OTP.'
            ], 429);
        }

        $otp = rand(100000, 999999);

        Otp::updateOrCreate(
            [
                'phone' => $request->phone,
                'email' => $request->email
            ],
            [
                'otp' => $otp,
                'expires_at' => now()->addMinutes(5)
            ]
        );

        Mail::to($request->email)->send(new OtpMail($otp));

        return response()->json([
            'status' => true,
            'message' => 'OTP resent to mobile & email'
        ]);
    }


    public function verifyOtp(Request $request)
    {
        $otp = Otp::where('phone', $request->phone)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otp) {
            return response()->json(['status' => false, 'message' => 'Invalid OTP']);
        }

        return response()->json(['status' => true]);
    }
}
