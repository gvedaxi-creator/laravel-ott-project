@extends('layouts.user')

@section('title', 'My List | AuraPlay Elite')

@section('content')
<style>
    /* Premium Page Background */
    .mylist-container {
        min-height: 100vh;
        background: radial-gradient(circle at bottom left, #1a0b0b 0%, #000 50%);
    }

    /* Interactive List Cards */
    .list-card {
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .list-card:hover {
        transform: scale(1.05);
        z-index: 20;
    }

    .list-card:hover .remove-btn {
        opacity: 1;
        transform: translateY(0);
    }

    .glass-header {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }
</style>

<div class="mylist-container p-10 md:p-20">
    
    <div class="mb-16 flex items-end justify-between border-b border-white/5 pb-8">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <span class="w-8 h-1 bg-red-600 rounded-full"></span>
                <span class="text-red-500 text-[10px] font-black uppercase tracking-[0.4em]">Personal Collection</span>
            </div>
            <h1 class="text-5xl md:text-7xl font-[900] tracking-tighter italic uppercase leading-none">
                My <span class="text-red-600">List</span>
            </h1>
        </div>
        
        <div class="hidden md:block glass-header px-6 py-3 rounded-2xl">
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">
                Total Saved: <span class="text-white ml-2">{{ $movies->count() }} Titles</span>
            </p>
        </div>
    </div>

    @if($movies->count())

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-x-8 gap-y-12">

            @foreach($movies as $item)

                <div class="list-card group relative">
                    <div class="relative aspect-[2/3] overflow-hidden rounded-[2.5rem] border border-white/10 shadow-2xl bg-zinc-900">
                        <img src="{{ asset('storage/' . $item->movie->poster) }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        
                        <form action="{{ route('remove.from.list', $item->id) }}" method="POST" 
                              class="remove-btn absolute top-4 right-4 opacity-0 -translate-y-2 transition-all duration-300">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-10 h-10 bg-black/60 backdrop-blur-md border border-white/20 rounded-full flex items-center justify-center text-white hover:bg-red-600 hover:border-red-600 transition-colors shadow-2xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </form>

                        <a href="{{ route('movie.show', $item->movie->id) }}" 
                           class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <div class="w-16 h-16 bg-white text-black rounded-full flex items-center justify-center shadow-2xl transform scale-75 group-hover:scale-100 transition-transform">
                                <svg class="w-8 h-8 fill-current translate-x-1" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        </a>
                    </div>

                    <div class="mt-5 px-2">
                        <h3 class="text-sm font-black tracking-tight uppercase italic truncate group-hover:text-red-600 transition duration-300">
                            {{ $item->movie->title }}
                        </h3>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-[9px] text-zinc-500 font-bold uppercase tracking-widest">Added Recently</span>
                            <span class="w-1 h-1 bg-zinc-700 rounded-full"></span>
                            <span class="text-[9px] text-red-600 font-black uppercase">Elite</span>
                        </div>
                    </div>
                </div>

            @endforeach

        </div>

    @else

        <div class="py-40 flex flex-col items-center justify-center border-2 border-dashed border-white/5 rounded-[4rem] bg-zinc-950/20">
            <div class="w-20 h-20 bg-zinc-900 rounded-full flex items-center justify-center mb-6 text-zinc-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
            </div>
            <h2 class="text-2xl font-[900] tracking-tighter italic uppercase text-zinc-500">Your list is empty</h2>
            <a href="/user/home" class="mt-6 text-[10px] font-black uppercase tracking-[0.3em] text-white hover:text-red-600 transition-colors">Start Discovering →</a>
        </div>

    @endif

</div>
@endsection