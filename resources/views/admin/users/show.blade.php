@extends('layouts.admin')
@section('admin_title', 'User Profile')
@section('admin_content')

<div class="px-8 py-6 max-w-7xl mx-auto">
    {{-- BACK NAVIGATION --}}
    <div class="mb-8">
        <a href="{{ route('admin.users.index') }}" class="text-zinc-500 hover:text-white text-[10px] font-black uppercase tracking-[0.2em] flex items-center gap-2 transition-all group">
            <span class="group-hover:-translate-x-1 transition-transform text-xs">←</span> Return to User Base
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- 👤 IDENTITY CARD --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-zinc-950/50 border border-white/5 rounded-[2.5rem] p-8 backdrop-blur-sm shadow-2xl relative overflow-hidden">
                {{-- Ambient Background Glow --}}
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-red-600/10 blur-[100px] rounded-full"></div>
                
                <div class="relative z-10 flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-3xl bg-gradient-to-tr from-red-600 to-orange-500 p-[1px] mb-6 shadow-xl shadow-red-600/10">
                        <div class="w-full h-full rounded-3xl bg-zinc-900 flex items-center justify-center text-3xl font-black text-white italic">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    </div>
                    
                    <h2 class="text-3xl font-[900] tracking-tighter text-white uppercase italic leading-tight">{{ $user->name }}</h2>
                    <p class="text-xs font-medium text-zinc-500 mb-6">{{ $user->email }}</p>
                    
                    <div class="flex items-center gap-2 px-4 py-2 bg-white/5 rounded-full border border-white/5">
                        <span class="w-1.5 h-1.5 rounded-full {{ $user->is_active ? 'bg-green-500' : 'bg-red-600' }}"></span>
                        <span class="text-[9px] font-black uppercase tracking-widest text-zinc-400">
                            {{ $user->is_active ? 'Verified Account' : 'Account Suspended' }}
                        </span>
                    </div>
                </div>

                <div class="mt-10 pt-8 border-t border-white/5 space-y-4">
                    <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest text-zinc-500">
                        <span>Registration</span>
                        <span class="text-white">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                    
                    <form method="POST" action="{{ route('admin.users.toggle', $user->id) }}">
                        @csrf
                        <button class="w-full py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all {{ $user->is_active ? 'bg-zinc-900 text-zinc-400 hover:bg-red-600 hover:text-white' : 'bg-red-600 text-white hover:bg-white hover:text-black' }}">
                            {{ $user->is_active ? 'Restrict Access' : 'Grant Access' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- 📈 ACTIVITY & REVIEWS --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- SUMMARY TILES --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white/5 border border-white/5 rounded-[2rem] p-6">
                    <p class="text-[10px] font-black uppercase tracking-widest text-zinc-500 mb-1">Cineverse Reviews</p>
                    <p class="text-3xl font-black text-white italic tracking-tighter">{{ $user->reviews->count() }} <span class="text-sm font-bold text-zinc-600">Posts</span></p>
                </div>
                <div class="bg-white/5 border border-white/5 rounded-[2rem] p-6">
                    <p class="text-[10px] font-black uppercase tracking-widest text-zinc-500 mb-1">Average Sent Rating</p>
                    <p class="text-3xl font-black text-white italic tracking-tighter">
                        {{ number_format($user->reviews->avg('rating') ?? 0, 1) }} <span class="text-sm font-bold text-zinc-600">Stars</span>
                    </p>
                </div>
            </div>

            {{-- REVIEW TIMELINE --}}
            <div class="bg-zinc-950/50 border border-white/5 rounded-[2.5rem] overflow-hidden backdrop-blur-sm">
                <div class="px-10 py-6 border-b border-white/5 flex justify-between items-center bg-white/5">
                    <h3 class="text-xs font-black uppercase tracking-[0.3em] text-white italic">Recent Activity Feed</h3>
                </div>
                
                <div class="p-10 space-y-8">
                    @forelse($user->reviews as $review)
                    <div class="flex gap-6 group relative">
                        {{-- Connection Line --}}
                        @if(!$loop->last)
                            <div class="absolute left-6 top-12 bottom-[-2rem] w-[1px] bg-white/5"></div>
                        @endif

                        <div class="flex-shrink-0 w-12 h-16 rounded-lg bg-zinc-900 border border-white/10 overflow-hidden group-hover:border-red-600/50 transition-all">
                             <img src="{{ $review->movie->poster }}" class="w-full h-full object-cover opacity-50 group-hover:opacity-100 transition-opacity">
                        </div>
                        
                        <div class="flex-grow">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h4 class="text-sm font-bold text-white uppercase italic tracking-tight group-hover:text-red-600 transition-colors">
                                        {{ $review->movie->title }}
                                    </h4>
                                    <div class="flex items-center gap-2 mt-1">
                                        <div class="flex gap-0.5">
                                            @for($i = 1; $i <= 5; $i++)
                                                <span class="text-[10px] {{ $i <= $review->rating ? 'text-red-600' : 'text-zinc-800' }}">★</span>
                                            @endfor
                                        </div>
                                        <span class="text-[9px] text-zinc-600 font-bold uppercase tracking-widest">{{ $review->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                            <p class="text-zinc-400 text-xs leading-relaxed max-w-xl italic">{{ $review->review }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="py-12 text-center">
                        <p class="text-zinc-600 font-black uppercase tracking-[0.4em] text-[10px]">No interactions found for this profile</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endsection