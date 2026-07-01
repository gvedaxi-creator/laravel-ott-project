@extends('layouts.admin')
@section('admin_title', 'Create Subscription Plan')

@section('admin_content')

<div class="mb-8">
    <a href="{{ route('admin.plans.index') }}" class="text-zinc-500 hover:text-white transition font-black text-[10px] uppercase tracking-[0.3em]">
        ← Back to Plans
    </a>
</div>

<div class="glass p-12 rounded-[2.5rem] border border-white/5 shadow-2xl max-w-5xl">
    <h1 class="text-4xl font-[900] tracking-tighter text-white mb-10">New Subscription Tier</h1>
    
    <form action="{{ route('admin.plans.store') }}" method="POST" class="space-y-8">
        @csrf
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Left Side: Basic Info -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">Plan Name</label>
                    <input type="text" name="name" placeholder="e.g. Premium Ultra" required
                        class="w-full bg-black border border-white/10 rounded-2xl py-4 px-6 text-white focus:border-red-600 outline-none transition-all font-bold">
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">Price (₹)</label>
                        <input type="number" name="price" placeholder="999" required
                            class="w-full bg-black border border-white/10 rounded-2xl py-4 px-6 text-white focus:border-red-600 outline-none transition-all font-bold">
                    </div>
                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">Duration (Days)</label>
                        <input type="number" name="duration" placeholder="30" required
                            class="w-full bg-black border border-white/10 rounded-2xl py-4 px-6 text-white focus:border-red-600 outline-none transition-all font-bold">
                    </div>
                </div>
            </div>

            <!-- Right Side: Technical Specs -->
            <div class="space-y-6">
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">Video Quality</label>
                    <select name="video_quality" required
                        class="w-full bg-black border border-white/10 rounded-2xl py-4 px-6 text-white focus:border-red-600 outline-none transition-all font-bold appearance-none">
                        <option>SD</option>
                        <option>HD</option>
                        <option>4K</option>
                    </select>
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">Simultaneous Screens</label>
                    <input type="number" name="screens" placeholder="4" required
                        class="w-full bg-black border border-white/10 rounded-2xl py-4 px-6 text-white focus:border-red-600 outline-none transition-all font-bold">
                </div>

                <div class="pt-4">
                    <label class="flex items-center space-x-3 cursor-pointer group">
                        <div class="relative">
                            <input type="checkbox" name="is_ad_free" class="sr-only peer">
                            <div class="w-12 h-6 bg-zinc-800 rounded-full peer-checked:bg-red-600 transition-all"></div>
                            <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full peer-checked:translate-x-6 transition-all"></div>
                        </div>
                        <span class="text-xs font-black uppercase tracking-widest text-zinc-400 group-hover:text-white transition-colors">Toggle Ad-Free Status</span>
                    </label>
                </div>
            </div>
        </div>

        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-black py-5 rounded-2xl transition-all shadow-xl shadow-red-600/20 active:scale-[0.98] uppercase tracking-widest text-sm">
            Save Membership Plan
        </button>
    </form>
</div>

@endsection