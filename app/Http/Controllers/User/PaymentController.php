<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscription;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function show($id)
    {
        $subscription = Subscription::with('plan')->findOrFail($id);

        return view('user.payment', compact('subscription'));
    }

    
    public function success($id)
    {
         $subscription = \App\Models\Subscription::with('plan')->find($id);

    if (!$subscription) {
        return redirect('/user/plans')->with('error', 'Subscription not found');
    }

    
    $subscription->status = 'active';
    $subscription->start_date = now();
    $subscription->end_date = now()->addDays($subscription->plan->duration);

    $subscription->save();

    return redirect('/user/home')->with('success', 'Payment successful');

    }
}
