<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\City;
use App\Models\SubscriptionPlan;
use App\Models\UserSubscription;
use App\Models\PropertyInquiry;
use App\Models\Otp;
use Carbon\Carbon;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    public function plans()
    {
        $guest = session('guest_subscription');
        if (!$guest) {
            return redirect('/')->with('error', 'Session expired.');
        }

        $plans = SubscriptionPlan::where('name', '!=', 'Free')->get();

        return view('frontend.plans.plans', compact('plans'));

        // return view('subscription.plans', compact('guest'));
    }

    public function activate(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
            'email'   => 'required|email',
            'phone'   => 'required'
        ]);

        DB::beginTransaction();

        try {

            $plan = SubscriptionPlan::findOrFail($request->plan_id);

            // Deactivate old subscriptions
            UserSubscription::where('email', $request->email)
                ->where('phone', $request->phone)
                ->update(['is_active' => 0]);

            // Create new subscription
            UserSubscription::create([
                'email' => $request->email,
                'phone' => $request->phone,
                'subscription_plan_id' => $plan->id,
                'used_inquiries' => 0,
                'starts_at' => now(),
                'expires_at' => now()->addDays($plan->duration_days),
                'is_active' => 1
            ]);

            DB::commit();

            // Remove guest session
            $redirectUrl = session('intended_url', '/');

            // Clear sessions
            session()->forget(['guest_subscription', 'intended_url']);

            return back()->with('success', 'Subscription activated successfully!');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }
}
