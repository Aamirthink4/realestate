<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Property;

class CheckPlanLimit
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->guard('customer')->user();

        if (!$user) {
            return redirect()->route('customer.login');
        }

        $activePlan = $user->activePlan()->with('plan')->first();

        if (!$activePlan) {
            return redirect()->route('plans.show')
                ->with('error', 'Please purchase a subscription plan.');
        }

        if ($activePlan->end_date && now()->gt($activePlan->end_date)) {

            $activePlan->update(['is_active' => 0]);

            return redirect()->route('plans.show')
                ->with('error', 'Your plan has expired.');
        }

        $limit = $activePlan->plan->property_limit;

        $propertyCount = Property::where('user_id', $user->id)
            ->where('plan_id', $activePlan->plan_id)
            ->whereDate('created_at', '>=', $activePlan->start_date)
            ->count();

        if ($propertyCount >= $limit) {
            return redirect()->route('plans.show')
                ->with('error', 'Property limit reached. Please upgrade your plan.');
        }

        return $next($request);
    }
}
