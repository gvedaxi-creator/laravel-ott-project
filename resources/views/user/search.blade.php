@extends('layouts.user')

@section('title', 'Search Results for ' . $query)

@section('content')
<style>
    /* Cinematic Background for Search */
    .search-container {
        min-height: 100vh;
        background: radial-gradient(circle at top right, #1a0b0b 0%, #000 40%);
    }

    /* Interactive Movie Cards */
    .movie-card {
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .movie-card:hover {
        transform: scale(1.05) translateY(-10px);
        z-index: 10;
    }

    .movie-card:hover .movie-overlay {
        opacity: 1;
    }

    .glass-query {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }
</style>

<div class="search-container p-10 md:p-20">
    
    <div class="mb-12 animate-in fade-in slide-in-from-left duration-700">
        <div class="flex items-center gap-3 mb-2">
            <span class="w-10 h-[2px] bg-red-600"></span>
            <span class="text-red-500 text-[10px] font-black uppercase tracking-[0.4em]">Search Engine</span>
        </div>
        
        <div class="flex flex-wrap items-baseline gap-4">
            <h1 class="text-4xl md:text-6xl font-[900] tracking-tighter italic uppercase leading-none">
                Results for
            </h1>
            <span class="glass-query px-6 py-2 rounded-2xl text-red-600 text-3xl md:text-5xl font-black italic tracking-tighter">
                "{{ $query }}"
            </span>
        </div>
    </div>

    @if($movies->count())

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-8">

            @foreach($movies as $movie)

                <div class="movie-card group relative">
                    <a href="{{ route('movie.show', $movie->id) }}">
                        <div class="relative aspect-[2/3] overflow-hidden rounded-[2rem] border border-white/5 bg-zinc-900 shadow-2xl">
                            <img src="{{ asset('storage/' . $movie->poster) }}"
                                 class="w-full h-full object-cover transition-all duration-700 group-hover:scale-110 group-hover:brightness-50">
                            
                            <div class="movie-overlay absolute inset-0 flex flex-col justify-end p-6 opacity-0 transition-opacity duration-300 bg-gradient-to-t from-black via-transparent to-transparent">
                                <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center shadow-2xl mb-4 transform translate-y-4 group-hover:translate-y-0 transition-transform">
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                                <span class="bg-white/10 backdrop-blur-md border border-white/10 text-[8px] font-black px-2 py-1 rounded w-max uppercase tracking-widest mb-2">
                                    Ultra HD
                                </span>
                            </div>
                        </div>

                        <div class="mt-4 px-2">
                            <h3 class="text-sm font-black tracking-tight uppercase italic group-hover:text-red-600 transition duration-300">
                                {{ $movie->title }}
                            </h3>
                            <p class="text-[9px] text-zinc-500 font-bold uppercase tracking-widest mt-1">
                                Action • Elite Stream
                            </p>
                        </div>
                    </a>
                </div>

            @endforeach

        </div>

    @else

        <div class="flex flex-col items-center justify-center py-40 opacity-40">
            <svg class="w-20 h-20 mb-6 text-zinc-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <h2 class="text-2xl font-black uppercase tracking-[0.2em] italic">No Matches Found</h2>
            <p class="text-zinc-500 text-sm mt-2">Try searching for a different cinematic journey.</p>
        </div>

    @endif

</div>

@endsection