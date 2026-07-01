<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;

class UserPlanController extends Controller
{
    // Show plans
    public function index()
    {
        $plans = Plan::all();
        return view('user.plans', compact('plans'));
    }

    // Select plan
    public function selectPlan(Request $request)
    {
        $user = Auth::user();

        $plan = Plan::findOrFail($request->plan_id);

        //Check existing active subscription
        $existing = Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now())
            ->first();

        if ($existing) {
            return redirect()->route('user.home')
                ->with('success', 'You already have an active subscription');
        }

        //Remove old pending subscriptions
        Subscription::where('user_id', $user->id)
            ->where('status', 'pending')
            ->delete();

        // Create new pending subscription
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'amount' => $plan->price,
            'status' => 'pending'
        ]);

        return redirect()->route('payment.page', $subscription->id);
    }

    // Payment page
    public function paymentPage($id)
    {
        $subscription = Subscription::findOrFail($id);
        return view('user.payment', compact('subscription'));
    }

    // Payment success 
    public function paymentSuccess($id)
    {
        $subscription = Subscription::findOrFail($id);

        //Prevent re-activation
        if ($subscription->status === 'active') {
            return redirect()->route('user.home')
                ->with('success', 'Subscription already active');
        }

        // Activate subscription
        $subscription->update([
            'status' => 'active',
            'start_date' => now(),
            'end_date' => now()->addMonth() // you can change duration
        ]);

        return redirect()->route('user.home')
        ->with('success', 'Subscription activated successfully ... !');
    }
}