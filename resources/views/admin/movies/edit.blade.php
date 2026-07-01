@extends('layouts.admin')
@section('admin_title', 'Edit Movie')

@section('admin_content')

<div class="mb-8 flex items-center justify-between">
    <a href="{{ route('admin.movies.index') }}" 
       class="text-zinc-500 hover:text-white transition font-black text-[10px] uppercase tracking-[0.3em]">
        ← Cancel Edit
    </a>
</div>

<div class="glass p-12 rounded-[2.5rem] border border-white/5 shadow-2xl max-w-5xl">

    <!-- HEADER -->
    <div class="flex items-center space-x-8 mb-12">
        <div class="w-20 h-28 rounded-xl overflow-hidden border border-white/10 shadow-2xl">
            <img src="{{ asset('storage/' . $movie->poster) }}" class="w-full h-full object-cover">
        </div>
        <h1 class="text-4xl font-[900] tracking-tighter text-white">
            Edit Movie
        </h1>
    </div>
    
    <form action="{{ route('admin.movies.update', $movie->id) }}" method="POST" enctype="multipart/form-data" class="space-y-10">
        @csrf 
        @method('PUT')
        
        
        <div class="space-y-3">
            <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">
                Title
            </label>
            <input type="text" name="title" value="{{ $movie->title }}" required
                class="w-full bg-black border border-white/10 rounded-2xl py-4 px-6 text-white focus:border-red-600 outline-none font-bold">
        </div>

        
        <div class="space-y-4">
            <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">
                Categories
            </label>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">

                @foreach($categories as $cat)
                    <label class="flex items-center gap-3 bg-white/5 border border-white/10 px-4 py-3 rounded-xl cursor-pointer hover:border-red-600 transition">

                        <input type="checkbox" name="categories[]" value="{{ $cat->id }}"
                            class="accent-red-600 w-4 h-4"
                            {{ $movie->categories->contains($cat->id) ? 'checked' : '' }}>

                        <span class="text-sm font-bold text-white">
                            {{ $cat->name }}
                        </span>

                    </label>
                @endforeach

            </div>
        </div>

        
        <div class="space-y-3">
            <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">
                Description
            </label>
            <textarea name="description" rows="4"
                class="w-full bg-black border border-white/10 rounded-2xl py-4 px-6 text-white focus:border-red-600 outline-none font-medium">{{ $movie->description }}</textarea>
        </div>

        
        <div class="grid md:grid-cols-2 gap-8">

            
            <div class="space-y-3">
                <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">
                    Replace Poster
                </label>
                <input type="file" name="poster"
                    class="w-full bg-white/5 border border-white/10 rounded-2xl py-3 px-4 text-xs text-zinc-400
                    file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0
                    file:text-[10px] file:font-black file:uppercase
                    file:bg-red-600 file:text-white">
            </div>

            
            <div class="space-y-3">
                <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">
                    Replace Video
                </label>
                <input type="file" name="video"
                    class="w-full bg-white/5 border border-white/10 rounded-2xl py-3 px-4 text-xs text-zinc-400
                    file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0
                    file:text-[10px] file:font-black file:uppercase
                    file:bg-zinc-800 file:text-white">
            </div>

        </div>

        
        <button type="submit"
            class="w-full bg-red-600 hover:bg-red-700 text-white font-black py-5 rounded-2xl transition-all shadow-xl shadow-red-600/20 active:scale-[0.98] uppercase tracking-widest text-sm">

            Save Movie Changes

        </button>

    </form>

</div>

@endsection