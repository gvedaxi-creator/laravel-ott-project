@extends('layouts.user')

@section('title', $movie->title . ' | AuraPlay Elite')

@section('content')
<style>
    .movie-detail-hero {
        background: linear-gradient(to right, #000 20%, rgba(0,0,0,0.4) 50%, transparent 100%),
                    url("{{ asset('storage/' . $movie->poster) }}");
        background-size: cover;
        background-position: center;
        min-height: 95vh;
    }

    .glass-panel {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    /* Custom Rating Radio Stars */
    .rating-input:checked ~ label,
    .rating-input:hover ~ label { color: #ef4444; }
    .rating-group { display: flex; flex-direction: row-reverse; justify-content: flex-end; }
</style>

<div class="movie-detail-hero relative flex items-center">
    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>

    <div class="container mx-auto px-6 md:px-20 relative z-10 py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
            
            {{-- Left: Poster --}}
            <div class="hidden lg:block lg:col-span-4">
                <div class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-red-600 to-red-900 rounded-[2.5rem] blur opacity-25 group-hover:opacity-50 transition duration-1000"></div>
                    <img src="{{ asset('storage/' . $movie->poster) }}" 
                         class="relative w-full rounded-[2.5rem] shadow-2xl border border-white/10 transform transition-transform duration-700 group-hover:scale-[1.02]">
                </div>
            </div>

            {{-- Right: Content --}}
            <div class="lg:col-span-8">
                <div class="flex items-center gap-4 mb-8">
                    <span class="bg-red-600 text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-[0.2em] shadow-lg shadow-red-600/20">Premium Content</span>
                    <span class="text-zinc-400 text-sm font-bold tracking-wide">2h 45m • 2024 • 18+</span>
                </div>

                <h1 class="text-7xl md:text-9xl font-[900] tracking-tighter italic leading-none mb-8 drop-shadow-2xl text-white">
                    {{ $movie->title }}
                </h1>

                <div class="glass-panel p-10 rounded-[2.5rem] mb-12 max-w-3xl">
                    <h3 class="text-red-500 text-[11px] font-black uppercase tracking-[0.4em] mb-4">The Storyline</h3>
                    <p class="text-zinc-300 text-xl leading-relaxed font-light">
                        {{ $movie->description }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-6">
                    <a href="{{ route('movie.player', $movie->id) }}"
                       class="bg-white text-black hover:bg-red-600 hover:text-white px-14 py-6 rounded-2xl font-black uppercase tracking-widest text-xs transition-all duration-500 flex items-center gap-3 shadow-[0_20px_50px_rgba(255,255,255,0.1)] hover:shadow-red-600/40">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        Stream Now
                    </a>

                    @if($isInList)
                        <div class="flex items-center gap-3 bg-white/5 backdrop-blur-xl border border-white/10 px-10 py-6 rounded-2xl">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            <span class="text-zinc-300 text-xs font-black uppercase tracking-widest">In Your List</span>
                        </div>
                    @else
                        <form action="{{ route('add.to.list', $movie->id) }}" method="POST">
                            @csrf
                            <button class="bg-zinc-900/50 hover:bg-zinc-800 border border-white/5 px-10 py-6 rounded-2xl text-white font-black uppercase tracking-widest text-xs transition-all duration-300 flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Add to List
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-black pt-20 pb-32 px-6 md:px-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-20">
        
        {{-- Reviews Section --}}
        <div class="lg:col-span-7">
            <h2 class="text-3xl font-black italic uppercase tracking-tighter mb-12 flex items-center gap-4 text-white">
                <span class="w-12 h-1.5 bg-red-600 rounded-full"></span>
                Community Reviews
            </h2>

            @auth
            <div class="glass-panel p-8 rounded-[2rem] mb-12 border-red-600/20">
                <h4 class="text-white font-bold mb-6">Write a Review</h4>
                <form action="{{ route('review.store', $movie->id) }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="flex items-center gap-4">
                        <span class="text-zinc-400 text-sm font-bold uppercase tracking-widest">Rating:</span>
                        <div class="rating-group">
                            @for($i=5; $i>=1; $i--)
                                <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" class="hidden rating-input" required />
                                <label for="star{{ $i }}" class="cursor-pointer text-2xl text-zinc-600 hover:text-red-500 transition-colors">★</label>
                            @endfor
                        </div>
                    </div>

                    <textarea name="review" rows="3" 
                        class="w-full bg-white/5 border border-white/10 rounded-2xl p-5 text-white placeholder-zinc-500 focus:outline-none focus:border-red-600 transition-all"
                        placeholder="What did you think of the film?"></textarea>

                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-black uppercase tracking-widest text-[10px] px-8 py-4 rounded-xl transition-all">
                        Post Review
                    </button>
                </form>
            </div>
            @endauth

            <div class="space-y-6">
                @forelse($movie->reviews as $review)
                    <div class="glass-panel p-8 rounded-[2rem] hover:border-white/20 transition-all">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-white font-black uppercase text-sm tracking-tighter">{{ $review->user->name }}</p>
                                <div class="flex text-red-500 mt-1">
                                    @for($s=1; $s<=5; $s++)
                                        <span class="text-xs">{{ $s <= $review->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                            </div>
                            <span class="text-zinc-600 text-[10px] font-bold uppercase">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-zinc-400 font-medium leading-relaxed">{{ $review->review }}</p>
                    </div>
                @empty
                    <p class="text-zinc-600 italic">No reviews yet. Be the first to share your thoughts!</p>
                @endforelse
            </div>
        </div>

        {{-- Recommendations Section --}}
        <div class="lg:col-span-5">
            <h2 class="text-3xl font-black italic uppercase tracking-tighter mb-12 flex items-center gap-4 text-white">
                <span class="w-12 h-1.5 bg-zinc-800 rounded-full"></span>
                More Like This
            </h2>
            <div class="grid grid-cols-2 gap-6">
                @foreach(range(1, 4) as $item) {{-- Replace with actual $recommendations --}}
                <div class="aspect-[2/3] bg-zinc-900 rounded-[2rem] border border-white/5 group overflow-hidden relative">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-60"></div>
                    <div class="absolute inset-0 animate-pulse bg-white/5"></div>
                    <div class="absolute bottom-6 left-6 right-6 translate-y-4 group-hover:translate-y-0 transition-transform">
                        <div class="h-2 w-12 bg-red-600 rounded-full mb-3"></div>
                        <div class="h-4 w-24 bg-zinc-700 rounded-full"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection