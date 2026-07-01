@extends('layouts.user')

@section('title', 'Watching ' . $movie->title)

@section('content')
<style>
    body { background-color: #000; margin: 0; overflow: hidden; font-family: 'Inter', sans-serif; }
    
    .player-wrapper {
        position: fixed;
        inset: 0;
        z-index: 2000; /* Higher than the layout header */
        background: #000;
        display: flex;
        align-items: center;
        justify-content: center;
        user-select: none;
    }

    #videoPlayer {
        width: 100vw;
        height: 100vh;
        background: #000;
        object-fit: contain;
    }

    .v-gradient-top {
        position: absolute;
        top: 0; width: 100%; height: 250px;
        background: linear-gradient(to bottom, rgba(0,0,0,0.9) 0%, transparent 100%);
        z-index: 60; transition: opacity 0.5s ease;
    }

    .v-gradient-bottom {
        position: absolute;
        bottom: 0; width: 100%; height: 250px;
        background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, transparent 100%);
        z-index: 60; transition: opacity 0.5s ease;
    }

    .player-ui {
        position: absolute;
        inset: 0;
        z-index: 70;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 60px 50px;
        transition: opacity 0.4s ease, transform 0.4s ease;
    }

    .user-idle .player-ui, 
    .user-idle .v-gradient-top, 
    .user-idle .v-gradient-bottom { opacity: 0; cursor: none; }

    .seek-container {
        width: 100%; height: 6px;
        background: rgba(255,255,255,0.2);
        border-radius: 10px;
        cursor: pointer;
        position: relative;
        margin-bottom: 30px;
        transition: height 0.2s;
    }
    
    .seek-container:hover { height: 10px; }

    .seek-bar {
        position: absolute; height: 100%;
        background: #ef4444; border-radius: 10px; width: 0%;
        box-shadow: 0 0 20px rgba(239, 68, 68, 0.5);
    }
</style>

<div class="player-wrapper" id="playerWrapper">
    <div class="v-gradient-top"></div>
    <div class="v-gradient-bottom"></div>

    <div class="player-ui">
        <div class="flex justify-between items-start">
            <div class="flex items-center gap-8">
                <a href="{{ url()->previous() }}" class="p-5 bg-white/5 backdrop-blur-xl rounded-2xl hover:bg-red-600 transition-all border border-white/10 group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <span class="text-red-500 font-black uppercase tracking-[0.5em] text-[10px] block mb-2">AuraPlay Elite Cinematic</span>
                    <h1 class="text-5xl text-white font-[900] italic uppercase tracking-tighter leading-none">{{ $movie->title }}</h1>
                </div>
            </div>
            <div class="hidden lg:flex gap-4">
                <span class="px-4 py-2 bg-black/40 backdrop-blur-md border border-white/10 rounded-lg text-[10px] font-black text-white uppercase tracking-widest">4K ULTRA HD</span>
                <span class="px-4 py-2 bg-black/40 backdrop-blur-md border border-white/10 rounded-lg text-[10px] font-black text-white uppercase tracking-widest">Dolby Atmos</span>
            </div>
        </div>

        <div class="w-full">
            <div class="seek-container" id="seekContainer">
                <div class="seek-bar" id="seekBar"></div>
            </div>
            
            <div class="flex justify-between items-center text-white">
                <div class="flex items-center gap-10">
                    <button id="playPauseBtn" class="hover:scale-110 transition-transform text-white">
                        <svg id="playIcon" class="w-12 h-12 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        <svg id="pauseIcon" class="w-12 h-12 fill-current hidden" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                    </button>
                    
                    <div class="text-lg font-black tracking-tighter text-zinc-300">
                        <span id="currentTime" class="text-white">00:00</span> <span class="mx-2 text-zinc-600">/</span> <span id="duration">00:00</span>
                    </div>
                </div>

                <div class="flex items-center gap-10">
                    <div class="flex items-center gap-4 group">
                        <svg class="w-6 h-6 text-zinc-400" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/></svg>
                        <input type="range" id="volumeSlider" min="0" max="1" step="0.1" value="1" class="w-24 h-1 bg-zinc-800 rounded-lg appearance-none cursor-pointer accent-red-600">
                    </div>
                    <button id="fullScreenBtn" class="hover:text-red-500 transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" /></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <video id="videoPlayer">
        <source src="{{ asset('storage/' . $movie->video) }}" type="video/mp4">
    </video>
</div>

<script>
const video = document.getElementById('videoPlayer');
const wrapper = document.getElementById('playerWrapper');
const seekContainer = document.getElementById('seekContainer');
const seekBar = document.getElementById('seekBar');
const playPauseBtn = document.getElementById('playPauseBtn');
const playIcon = document.getElementById('playIcon');
const pauseIcon = document.getElementById('pauseIcon');
const volumeSlider = document.getElementById('volumeSlider');
const fullScreenBtn = document.getElementById('fullScreenBtn');
const timeDisplay = document.getElementById('currentTime');
const durationDisplay = document.getElementById('duration');

// 1. Core Functions
const togglePlay = () => {
    if (video.paused) {
        video.play();
        playIcon.classList.add('hidden');
        pauseIcon.classList.remove('hidden');
    } else {
        video.pause();
        playIcon.classList.remove('hidden');
        pauseIcon.classList.add('hidden');
    }
};

const formatTime = (seconds) => {
    const h = Math.floor(seconds / 3600);
    const m = Math.floor((seconds % 3600) / 60);
    const s = Math.floor(seconds % 60);
    return [h, m, s].map(v => v < 10 ? "0" + v : v).filter((v, i) => v !== "00" || i > 0).join(":");
};

// 2. Event Listeners
video.addEventListener('loadedmetadata', () => {
    durationDisplay.innerText = formatTime(video.duration);
    const saved = {{ $progress ?? 0 }};
    if (saved > 0 && saved < video.duration - 10) video.currentTime = saved;
});

video.addEventListener('timeupdate', () => {
    const percent = (video.currentTime / video.duration) * 100;
    seekBar.style.width = `${percent}%`;
    timeDisplay.innerText = formatTime(video.currentTime);
});

seekContainer.addEventListener('click', (e) => {
    const rect = seekContainer.getBoundingClientRect();
    const pos = (e.clientX - rect.left) / rect.width;
    video.currentTime = pos * video.duration;
});

volumeSlider.addEventListener('input', (e) => video.volume = e.target.value);

fullScreenBtn.addEventListener('click', () => {
    if (!document.fullscreenElement) wrapper.requestFullscreen();
    else document.exitFullscreen();
});

playPauseBtn.addEventListener('click', togglePlay);
video.addEventListener('click', togglePlay);
window.addEventListener('keydown', (e) => { if(e.code === 'Space') { e.preventDefault(); togglePlay(); } });

// 3. Idle UI Detection
let idleTimer;
const resetIdle = () => {
    wrapper.classList.remove('user-idle');
    clearTimeout(idleTimer);
    if (!video.paused) idleTimer = setTimeout(() => wrapper.classList.add('user-idle'), 3000);
};
['mousemove', 'click', 'keydown'].forEach(evt => window.addEventListener(evt, resetIdle));

// 4. Progress Auto-Save
let lastSaved = 0;
video.addEventListener('timeupdate', () => {
    let curr = Math.floor(video.currentTime);
    if (curr % 10 === 0 && curr !== lastSaved) {
        lastSaved = curr;
        fetch("{{ route('save.progress') }}", {
            method: "POST",
            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
            body: JSON.stringify({ movie_id: "{{ $movie->id }}", progress: curr })
        });
    }
});
</script>
@endsection