@extends('layouts.user')

@section('title', 'Profile | AuraPlay')

@section('content')

<div class="pt-32 px-6 md:px-16 max-w-5xl mx-auto">

    <!-- HEADER -->
    <div class="flex items-center gap-6 mb-12">
        
        <!-- Avatar -->
        <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-red-600 to-red-900 flex items-center justify-center text-3xl font-black shadow-lg">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

        <!-- Name + Tag -->
        <div>
            <h1 class="text-4xl font-black tracking-tight">
                {{ auth()->user()->name }}
            </h1>
            <p class="text-xs text-red-500 font-black uppercase tracking-widest mt-1">
                Elite Member
            </p>
        </div>

    </div>

    <!-- PROFILE CARD -->
    <div class="relative bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-10 shadow-2xl overflow-hidden">

        <!-- Glow effect -->
        <div class="absolute -top-20 -right-20 w-64 h-64 bg-red-600/20 blur-3xl rounded-full"></div>

        <!-- INFO GRID -->
        <div class="grid md:grid-cols-2 gap-8 relative z-10">

            <!-- NAME -->
            <div>
                <p class="text-xs text-zinc-400 uppercase tracking-widest mb-2">Name</p>
                <p class="text-xl font-bold">{{ auth()->user()->name }}</p>
            </div>

            <!-- EMAIL -->
            <div>
                <p class="text-xs text-zinc-400 uppercase tracking-widest mb-2">Email</p>
                <p class="text-xl font-bold">{{ auth()->user()->email }}</p>
            </div>

            <!-- SUBSCRIPTION -->
            @php
                $subscription = \App\Models\Subscription::where('user_id', auth()->id())
                    ->where('status','active')
                    ->latest()
                    ->first();
            @endphp

            <div class="md:col-span-2 mt-4">
                <p class="text-xs text-zinc-400 uppercase tracking-widest mb-3">Subscription</p>

                @if($subscription)
                    <div class="flex items-center justify-between bg-green-500/10 border border-green-500/20 px-6 py-4 rounded-xl">
                        <div>
                            <p class="text-green-400 font-bold">Active Plan</p>
                            <p class="text-sm text-zinc-400">
                                Valid till {{ \Carbon\Carbon::parse($subscription->end_date)->format('d M Y') }}
                            </p>
                        </div>

                        <span class="text-xs bg-green-500 text-black font-bold px-3 py-1 rounded-full">
                            ACTIVE
                        </span>
                    </div>
                @else
                    <div class="flex items-center justify-between bg-red-500/10 border border-red-500/20 px-6 py-4 rounded-xl">
                        <div>
                            <p class="text-red-400 font-bold">No Active Plan</p>
                            <p class="text-sm text-zinc-400">Subscribe to start watching</p>
                        </div>

                        <span class="text-xs bg-red-500 text-black font-bold px-3 py-1 rounded-full">
                            INACTIVE
                        </span>
                    </div>
                @endif
            </div>

        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex flex-wrap gap-4 mt-10 relative z-10">

            <a href="/user/plans"
               class="bg-red-600 hover:bg-red-700 px-6 py-3 rounded-xl font-bold transition-all duration-300 shadow-lg hover:scale-105">
                Change Plan
            </a>

            <form action="/logout" method="POST">
                @csrf
                <button class="bg-zinc-800 hover:bg-zinc-700 px-6 py-3 rounded-xl font-bold transition-all duration-300">
                    Logout
                </button>
            </form>

        </div>

    </div>

</div>

@endsection