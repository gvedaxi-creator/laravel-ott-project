<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Subscription;

class AuthController extends Controller
{
    public function showRegister(){
        return view('auth.register');
    }

    public function showLogin(){
        return view('auth.login');
    }

 
    public function register(Request $req){

        $req->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6'
        ]);

        $user = User::create([
            'name'=>$req->name,
            'email'=>$req->email,
            'password'=>Hash::make($req->password),
            'role'=>'user'
        ]);

       
        $otp = rand(100000, 999999);

        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(10)
        ]);

        
        Mail::raw("Your AuraPlay OTP is: $otp", function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('AuraPlay OTP Verification');
        });

       
        session(['user_id' => $user->id]);

        return redirect('/verify-otp');
    }

    
    public function showOtpForm(){
        return view('auth.verify-otp');
    }

    
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required'
        ]);

        $user = User::find(session('user_id'));

        if(!$user){
            return redirect('/register')->with('error','Session expired');
        }

        $enteredOtp = trim($request->otp);
        $actualOtp = trim((string)$user->otp);

        if ($enteredOtp !== $actualOtp) {
            return back()->with('error', 'Invalid OTP');
        }

        if (!$user->otp_expires_at || $user->otp_expires_at < now()) {
            return back()->with('error', 'OTP expired');
        }

        
        $user->update([
            'otp' => null,
            'otp_expires_at' => null
        ]);

        Auth::login($user);
        session()->forget('user_id');

        
        return redirect('/user/plans')->with('success', 'Verified successfully');
    }

   
    public function resendOtp()
    {
        $user = User::find(session('user_id'));

        if(!$user){
            return redirect('/register')->with('error','Session expired');
        }

        $otp = rand(100000, 999999);

        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(10)
        ]);

        Mail::raw("Your new AuraPlay OTP is: $otp", function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('AuraPlay OTP Resent');
        });

        return back()->with('success','OTP resent successfully');
    }

   
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            $user = Auth::user();

            
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            
            $subscription = Subscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->whereDate('end_date', '>=', now())
                ->first();

            if ($subscription) {
                return redirect()->route('user.home'); 
            } else {
                return redirect()->route('plans.index'); 
            }
        }

        return back()->with('error', 'Invalid credentials');
    }

    public function logout(){
        Auth::logout();
        return redirect('/login');
    }
}