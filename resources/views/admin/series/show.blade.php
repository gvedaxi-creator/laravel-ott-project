@extends('layouts.admin')
@section('admin_title', 'Series Management')
@section('admin_content')

<div class="px-8 py-6 max-w-6xl mx-auto">
    
    {{-- BACK NAVIGATION --}}
    <div class="mb-8 flex items-center justify-between">
        <a href="{{ route('admin.series.index') }}" 
           class="group flex items-center gap-3 text-[10px] font-black uppercase tracking-[0.3em] text-zinc-500 hover:text-white transition-all">
            <span class="p-2 rounded-lg bg-white/5 border border-white/5 group-hover:border-red-600/50 group-hover:text-red-600 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M15 19l-7-7 7-7" />
                </svg>
            </span>
            Back to Library
        </a>
        
        <div class="h-[1px] flex-grow mx-8 bg-gradient-to-r from-white/10 to-transparent"></div>
    </div>

    {{-- SERIES HERO --}}
    <div class="relative overflow-hidden rounded-[3rem] bg-zinc-900 border border-white/5 mb-12 shadow-2xl">
        <div class="absolute inset-0 opacity-20">
            @if($series->thumbnail)
                <img src="{{ asset('storage/'.$series->thumbnail) }}" class="w-full h-full object-cover blur-xl">
            @endif
        </div>
        <div class="relative z-10 p-10 flex flex-col md:flex-row gap-8 items-center">
            <div class="w-32 h-44 rounded-2xl overflow-hidden shadow-2xl border border-white/10 shrink-0 bg-zinc-950">
                @if($series->thumbnail)
                    <img src="{{ asset('storage/'.$series->thumbnail) }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-red-600 font-black italic text-xs">N/A</div>
                @endif
            </div>
            <div class="flex-grow text-center md:text-left">
                <h2 class="text-4xl font-[900] tracking-tighter italic uppercase text-white leading-none">{{ $series->title }}</h2>
                <div class="flex flex-wrap justify-center md:justify-start gap-3 mt-4">
                    <span class="px-3 py-1 bg-red-600/10 text-red-600 text-[9px] font-black uppercase rounded-full border border-red-600/20">Series Hub</span>
                    <span class="px-3 py-1 bg-white/5 text-zinc-400 text-[9px] font-black uppercase rounded-full border border-white/5">{{ $series->seasons->count() }} Seasons</span>
                </div>
            </div>
            <div class="bg-black/40 backdrop-blur-md p-6 rounded-3xl border border-white/5 w-full md:w-auto">
                <p class="text-[9px] font-black uppercase tracking-widest text-zinc-500 mb-3 ml-1">New Season</p>
                <form method="POST" action="{{ route('admin.season.store') }}" class="flex gap-2">
                    @csrf
                    <input type="hidden" name="series_id" value="{{ $series->id }}">
                    <input type="text" name="title" placeholder="e.g. Season 01" required
                        class="bg-zinc-900 border border-white/10 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-red-600 transition-all">
                    <button class="bg-red-600 hover:bg-white hover:text-black text-white px-4 py-2 rounded-xl font-black uppercase text-[9px] transition-all">Add</button>
                </form>
            </div>
        </div>
    </div>

    {{-- SEASONS LOOP --}}
    <div class="space-y-12">
        @forelse($series->seasons as $season)
            <div class="bg-zinc-950/50 border border-white/5 rounded-[2.5rem] overflow-hidden backdrop-blur-sm">
                <div class="bg-white/5 px-8 py-5 flex items-center justify-between border-b border-white/5">
                    <h3 class="text-xl font-black italic uppercase text-white">{{ $season->title }}</h3>
                </div>

                <div class="p-8">
                    {{-- UPLOAD EPISODE FORM --}}
                    <div class="mb-8 p-8 bg-zinc-900/40 rounded-[2rem] border border-white/5">
                        <h4 class="text-[9px] font-black uppercase tracking-widest text-red-600 mb-6 ml-1">Deploy New Episode</h4>
                        <form method="POST" action="{{ route('admin.episode.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-6">
                            @csrf
                            <input type="hidden" name="season_id" value="{{ $season->id }}">
                            
                            <div class="md:col-span-4">
                                <label class="text-[8px] font-bold text-zinc-500 uppercase tracking-widest mb-2 block ml-1">Episode Title</label>
                                <input type="text" name="title" placeholder="e.g. The Beginning" required
                                    class="w-full bg-black/40 border border-white/10 rounded-xl px-5 py-3 text-xs text-white focus:border-red-600 transition-all">
                            </div>

                            <div class="md:col-span-5">
                                <label class="text-[8px] font-bold text-zinc-500 uppercase tracking-widest mb-2 block ml-1">Video File (MP4/MKV)</label>
                                <div class="relative group">
                                    <input type="file" name="video" id="file_{{ $season->id }}" class="hidden" required onchange="updateFileName(this, 'label_{{ $season->id }}')">
                                    <label for="file_{{ $season->id }}" id="label_{{ $season->id }}" class="flex items-center gap-3 w-full bg-black/40 border border-white/10 rounded-xl px-5 py-3 text-xs text-zinc-500 cursor-pointer hover:border-zinc-500 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                        <span class="truncate">Select Video File</span>
                                    </label>
                                </div>
                            </div>

                            <div class="md:col-span-3 flex items-end">
                                <button class="w-full bg-white text-black hover:bg-red-600 hover:text-white font-black uppercase text-[10px] py-[14px] rounded-xl transition-all shadow-lg">
                                    Upload & Publish
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- EPISODE LIST --}}
                    <div class="space-y-3">
                        @forelse($season->episodes as $episode)
                            <div class="group flex items-center justify-between bg-black/20 hover:bg-white/[0.03] border border-white/5 px-6 py-4 rounded-2xl transition-all">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-zinc-900 flex items-center justify-center text-red-600 shadow-inner">
                                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-bold text-white leading-tight">{{ $episode->title }}</h5>
                                        <p class="text-[9px] text-zinc-600 font-medium uppercase tracking-tighter mt-1 truncate max-w-[200px]">
                                            {{ basename($episode->video) }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <form method="POST" action="{{ route('admin.episode.delete', $episode->id) }}">
                                        @csrf @method('DELETE')
                                        <button class="p-2 text-zinc-700 hover:text-red-500 transition-all bg-zinc-900/50 rounded-lg border border-white/5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-center py-4 text-zinc-600 text-[10px] uppercase font-black tracking-widest">No Episodes Deployed Yet</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @empty
            <div class="py-20 text-center border-2 border-dashed border-white/5 rounded-[3rem]">
                <p class="text-zinc-600 font-black uppercase tracking-[0.4em] text-xs text-center">Archive is Empty — Initialize a Season</p>
            </div>
        @endforelse
    </div>
</div>

<script>
    function updateFileName(input, labelId) {
        const label = document.getElementById(labelId);
        if (input.files.length > 0) {
            label.classList.add('text-white', 'border-red-600/50');
            label.querySelector('span').textContent = input.files[0].name;
        }
    }
</script>

@endsection