@extends('layouts.admin')
@section('admin_title', 'Create Series')
@section('admin_content')

<div class="px-8 py-6 max-w-4xl">
    {{-- Header --}}
    <div class="mb-10">
        <h2 class="text-3xl font-[900] tracking-tighter italic uppercase text-white">
            Deploy <span class="text-red-600">Series</span>
        </h2>
    </div>

    {{-- Form Container --}}
    <div class="bg-zinc-950/50 border border-white/5 rounded-[2.5rem] p-10 backdrop-blur-md shadow-2xl">
        <form method="POST" action="{{ route('admin.series.store') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Left Column: Text Data --}}
                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 ml-1">Series Title</label>
                        <input type="text" name="title" placeholder="e.g. Cyberpunk 2077" required
                            class="w-full bg-zinc-900/50 border border-white/10 rounded-2xl px-6 py-4 text-white placeholder:text-zinc-700 focus:outline-none focus:border-red-600 transition-all font-bold">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 ml-1">Narrative Description</label>
                        <textarea name="description" rows="6" placeholder="Enter series synopsis..."
                            class="w-full bg-zinc-900/50 border border-white/10 rounded-3xl px-6 py-4 text-white placeholder:text-zinc-700 focus:outline-none focus:border-red-600 transition-all text-sm leading-relaxed"></textarea>
                    </div>
                </div>

                {{-- Right Column: Upload --}}
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 ml-1">Series Thumbnail</label>
                    <div class="relative group h-[324px]">
                        <input type="file" name="thumbnail" id="thumbnail" class="hidden" onchange="previewImage(event)">
                        <label for="thumbnail" class="cursor-pointer flex flex-col items-center justify-center h-full border-2 border-dashed border-white/10 bg-zinc-900/30 rounded-3xl hover:border-red-600/50 transition-all overflow-hidden relative">
                            <div id="placeholder-content" class="flex flex-col items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-zinc-600 mb-4 group-hover:text-red-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-[10px] font-black uppercase tracking-widest text-zinc-500">Upload Poster</span>
                            </div>
                            <img id="output" class="hidden absolute inset-0 w-full h-full object-cover">
                        </label>
                    </div>
                </div>
            </div>

            {{-- Footer Actions --}}
            <div class="flex items-center justify-between pt-6 border-t border-white/5">
                <a href="{{ route('admin.series.index') }}" class="text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 hover:text-white transition">
                    ← Back to Library
                </a>
                
                <button type="submit" class="bg-red-600 hover:bg-white hover:text-black text-white px-12 py-4 rounded-2xl font-black uppercase tracking-widest text-[11px] transition-all shadow-xl shadow-red-600/20 flex items-center gap-3">
                    Deploy Collection
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var output = document.getElementById('output');
            var placeholder = document.getElementById('placeholder-content');
            output.src = reader.result;
            output.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

@endsection