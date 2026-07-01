@extends('layouts.admin')
@section('admin_title', 'Edit Series')
@section('admin_content')

<div class="px-8 py-6 max-w-5xl mx-auto">
    {{-- Header --}}
    <div class="mb-10 flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-[900] tracking-tighter italic uppercase text-white leading-none">
                Edit <span class="text-red-600">Series</span>
            </h2>
            <p class="text-[10px] text-zinc-500 font-black uppercase tracking-[0.2em] mt-3">
                Modifying: {{ $series->title }}
            </p>
        </div>
        <a href="{{ route('admin.series.index') }}" class="text-[10px] font-black uppercase tracking-widest text-zinc-500 hover:text-white transition">
            ← Back to Library
        </a>
    </div>

    @if(session('success'))
        <div class="mb-8 p-4 bg-green-500/10 border border-green-500/20 rounded-2xl">
            <p class="text-green-500 text-xs font-bold text-center uppercase tracking-widest">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Form Grid --}}
    <div class="bg-zinc-950/50 border border-white/5 rounded-[2.5rem] p-10 backdrop-blur-md shadow-2xl">
        <form method="POST" action="{{ route('admin.series.update', $series->id) }}" enctype="multipart/form-data" class="space-y-10">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                {{-- Left: Text Inputs (7 Columns) --}}
                <div class="lg:col-span-7 space-y-8">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 ml-1">Series Title</label>
                        <input type="text" name="title" value="{{ $series->title }}" required
                            class="w-full bg-zinc-900/50 border border-white/10 rounded-2xl px-6 py-4 text-white placeholder:text-zinc-700 focus:outline-none focus:border-red-600 transition-all font-bold">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 ml-1">Narrative Description</label>
                        <textarea name="description" rows="8" 
                            class="w-full bg-zinc-900/50 border border-white/10 rounded-3xl px-6 py-4 text-white focus:outline-none focus:border-red-600 transition-all text-sm leading-relaxed">{{ $series->description }}</textarea>
                    </div>
                </div>

                {{-- Right: Thumbnail Preview & Upload (5 Columns) --}}
                <div class="lg:col-span-5 space-y-4">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 ml-1">Series Poster</label>
                    
                    <div class="relative group aspect-[2/3] w-full max-w-[280px] mx-auto overflow-hidden rounded-3xl border border-white/10 shadow-2xl">
                        {{-- Current Image / Preview Image --}}
                        <img id="preview" 
                             src="{{ $series->thumbnail ? asset('storage/'.$series->thumbnail) : 'https://via.placeholder.com/400x600' }}" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        
                        {{-- Upload Overlay --}}
                        <label for="thumbnail" class="absolute inset-0 bg-black/60 backdrop-blur-sm flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-red-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span class="text-[10px] font-black uppercase tracking-widest text-white">Change Poster</span>
                            <input type="file" name="thumbnail" id="thumbnail" class="hidden" onchange="previewImage(event)">
                        </label>
                    </div>
                    <p class="text-center text-[9px] text-zinc-600 font-bold uppercase tracking-tighter italic">Click poster to upload new image</p>
                </div>
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-end pt-8 border-t border-white/5">
                <button type="submit" class="bg-red-600 hover:bg-white hover:text-black text-white px-12 py-4 rounded-2xl font-black uppercase tracking-widest text-[11px] transition-all shadow-xl shadow-red-600/20 flex items-center gap-3">
                    Commit Changes
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const preview = document.getElementById('preview');
            preview.src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

@endsection