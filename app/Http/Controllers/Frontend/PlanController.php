<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\UserPlan;

class PlanController extends Controller
{
    public function index()
    {
         $plans = Plan::where('is_free', 0)->get();

        return view('frontend.plans.index', compact('plans'));
    }


    public function buy($id)
    {
        $user = auth()->guard('customer')->user();

        $plan = Plan::findOrFail($id);

        UserPlan::where('user_id', $user->id)
            ->update(['is_active' => 0]);

        UserPlan::create([
            'user_id'    => $user->id,
            'plan_id'    => $plan->id,
            'start_date' => now(),
            'end_date'   => $plan->duration_days
                ? now()->addDays($plan->duration_days)
                : null,
            'is_active'  => 1,
        ]);

        return redirect()->route('customer.dashboard')
            ->with('success', 'Plan activated successfully!');
    }
}
