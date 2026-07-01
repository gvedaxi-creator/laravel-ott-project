@extends('layouts.user')

@section('content')
<style>
    /* Prevent Header Overlap */
    .hero-container {
        padding-top: 80px; /* Adjust this to match your header height precisely */
    }

    /* High-End Card Design */
    .movie-card { 
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
        flex: 0 0 auto;
    }
    .movie-card:hover {
        transform: scale(1.03);
        box-shadow: 0 20px 40px rgba(220, 38, 38, 0.2);
    }
    
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

    /* Auto-Slider Smoothness */
    #heroSlider {
        scroll-behavior: smooth;
        display: flex;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
    }
    .hero-slide {
        scroll-snap-align: start;
        flex: 0 0 100%;
    }

    .glass-panel {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }
</style>

<div class="bg-black min-h-screen text-white pb-32">
    
    {{-- 1. AUTO-SLIDER HERO SECTION --}}
    <section class="hero-container relative h-[90vh] w-full overflow-hidden">
        <div id="heroSlider" class="scrollbar-hide h-full">
            @php 
                $sliderMovies = $categories->flatMap->movies->shuffle()->take(5); 
            @endphp
            
            @foreach($sliderMovies as $slide)
            <div class="hero-slide relative h-full w-full">
                <div class="absolute inset-0">
                    <img src="{{ asset('storage/' . $slide->poster) }}" class="w-full h-full object-cover brightness-[0.5]">
                    {{-- Cinematic Vignette --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-black via-transparent to-transparent"></div>
                </div>

                <div class="relative z-10 h-full flex flex-col justify-center px-8 md:px-20 max-w-[1200px]">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-2 py-0.5 bg-red-600 text-[9px] font-black uppercase tracking-widest rounded-sm">Featured</span>
                        <span class="text-zinc-400 text-[9px] font-bold uppercase tracking-[0.3em]">Cinematic Elite</span>
                    </div>
                    
                    <h1 class="text-5xl md:text-8xl font-[950] tracking-tighter italic leading-tight uppercase mb-6 drop-shadow-2xl">
                        {{ $slide->title }}
                    </h1>

                    <p class="text-zinc-300 text-sm md:text-base max-w-xl mb-10 opacity-70 leading-relaxed line-clamp-3">
                        {{ $slide->description }}
                    </p>

                    <div class="flex items-center gap-4">
                        <a href="{{ route('movie.player', $slide->id) }}" class="bg-white text-black px-10 py-4 rounded-full font-black uppercase tracking-widest text-[10px] transition-all hover:bg-red-600 hover:text-white flex items-center gap-3">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            Start Watching
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        {{-- Slider Indicators --}}
        <div class="absolute bottom-10 left-8 md:left-20 flex gap-3 z-30">
            @foreach($sliderMovies as $index => $dot)
                <div class="slider-dot w-8 h-1 rounded-full bg-white/20 transition-all duration-500 cursor-pointer" data-index="{{ $index }}"></div>
            @endforeach
        </div>
    </section>

    <div class="px-8 md:px-14 relative z-30 -mt-20 space-y-24">
        
        {{-- 2. REFINED CONTINUE WATCHING --}}
        @if($continueWatching->count())
        <section>
            <h2 class="text-xs font-black uppercase tracking-[0.4em] text-red-600 mb-8 flex items-center gap-4">
                Continue Watching 
                <span class="h-[1px] flex-grow bg-white/10"></span>
            </h2>
            <div class="flex gap-6 overflow-x-auto pb-6 scrollbar-hide">
                @foreach($continueWatching as $item)
                <div class="movie-card group min-w-[260px] md:min-w-[320px]">
                    <a href="{{ route('movie.player', $item->movie->id) }}">
                        <div class="relative aspect-video overflow-hidden rounded-2xl glass-panel">
                            <img src="{{ asset('storage/' . $item->movie->poster) }}" class="w-full h-full object-cover brightness-75 group-hover:brightness-100 transition-all duration-700">
                            
                            <div class="absolute bottom-0 left-0 right-0 p-5 bg-gradient-to-t from-black via-black/80 to-transparent">
                                <h3 class="text-xs font-black uppercase italic mb-3 truncate">{{ $item->movie->title }}</h3>
                                <div class="h-1 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div class="bg-red-600 h-full shadow-[0_0_12px_#ef4444]" style="width: {{ ($item->progress / ($item->movie->duration_sec ?? 6000)) * 100 }}%"></div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- 3. RANDOMIZED MOVIE DISCOVERY --}}
        <section>
            <h2 class="text-xs font-black uppercase tracking-[0.4em] text-zinc-500 mb-12 flex items-center gap-4">
                Discover Elite Content
                <span class="h-[1px] flex-grow bg-white/10"></span>
            </h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-x-6 gap-y-12">
                @php 
                    $allMovies = $categories->flatMap->movies->shuffle(); 
                @endphp
                @foreach($allMovies as $movie)
                <div class="movie-card group">
                    <a href="{{ route('movie.show', $movie->id) }}">
                        <div class="relative aspect-[2/3] overflow-hidden rounded-3xl glass-panel mb-4">
                            <img src="{{ asset('storage/' . $movie->poster) }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-[2px]">
                                <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center scale-75 group-hover:scale-100 transition-transform duration-300 shadow-[0_0_30px_rgba(220,38,38,0.5)]">
                                    <svg class="w-6 h-6 text-white fill-current ml-1" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                            </div>
                        </div>
                        <h3 class="text-[11px] font-black uppercase italic tracking-wider truncate group-hover:text-red-500 transition-colors">{{ $movie->title }}</h3>
                        <p class="text-[9px] font-bold text-zinc-600 uppercase tracking-widest mt-1">4K UHD • ELITE</p>
                    </a>
                </div>
                @endforeach
            </div>
        </section>

    </div>
</div>

<script>
    const slider = document.getElementById('heroSlider');
    const dots = document.querySelectorAll('.slider-dot');
    let currentIndex = 0;
    let scrollInterval;

    function updateDots(index) {
        dots.forEach(dot => {
            dot.style.backgroundColor = 'rgba(255,255,255,0.2)';
            dot.style.width = '20px';
        });
        if(dots[index]) {
            dots[index].style.backgroundColor = '#ef4444';
            dots[index].style.width = '40px';
        }
    }

    function startAutoScroll() {
        scrollInterval = setInterval(() => {
            currentIndex++;
            if (currentIndex >= dots.length) currentIndex = 0;
            
            slider.scrollTo({
                left: currentIndex * slider.offsetWidth,
                behavior: 'smooth'
            });
            updateDots(currentIndex);
        }, 6000);
    }

    // Manual Dot Clicking
    dots.forEach((dot, idx) => {
        dot.addEventListener('click', () => {
            clearInterval(scrollInterval);
            currentIndex = idx;
            slider.scrollTo({ left: idx * slider.offsetWidth, behavior: 'smooth' });
            updateDots(idx);
            startAutoScroll();
        });
    });

    // Handle manual swipe/scroll
    slider.addEventListener('scroll', () => {
        const index = Math.round(slider.scrollLeft / slider.offsetWidth);
        if(index !== currentIndex) {
            currentIndex = index;
            updateDots(currentIndex);
        }
    });

    updateDots(0);
    startAutoScroll();
</script>
@endsection