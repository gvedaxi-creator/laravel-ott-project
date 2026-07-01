@extends('layouts.admin')
@section('admin_title', 'Movies')

@section('admin_content')

<div class="flex justify-between items-center mb-10">
    <h1 class="text-6xl font-[900] tracking-tighter text-white flex items-center">
        <span class="mr-4">🎬</span> Movies
    </h1>

    <a href="{{ route('admin.movies.create') }}" 
       class="bg-red-600 hover:bg-red-700 text-white font-black px-8 py-4 rounded-2xl transition-all active:scale-95 shadow-lg shadow-red-600/20 flex items-center">
       + Add Movie
    </a>
</div>

<div class="glass rounded-[2rem] overflow-hidden border border-white/5 shadow-2xl">

    <table class="w-full text-left border-collapse">

        
        <thead>
            <tr class="bg-white/5 border-b border-white/5 text-zinc-500 text-[10px] font-black uppercase tracking-[0.2em]">
                <th class="px-10 py-6">Poster</th>
                <th class="px-10 py-6">Title & Categories</th>
                <th class="px-10 py-6 text-right">Actions</th>
            </tr>
        </thead>

        
        <tbody class="divide-y divide-white/5">

            @forelse($movies as $movie)

            <tr class="hover:bg-white/[0.02] transition-all group">

                
                <td class="px-10 py-6">
                    <div class="w-16 h-24 rounded-xl overflow-hidden border border-white/10 group-hover:border-red-600/50 transition-all shadow-2xl">
                        <img src="{{ asset('storage/' . $movie->poster) }}" class="w-full h-full object-cover">
                    </div>
                </td>

                
                <td class="px-10 py-6">

                    <h3 class="text-xl font-bold text-white mb-3 tracking-tight">
                        {{ $movie->title }}
                    </h3>

                    
                    <div class="flex flex-wrap gap-2">

                        @forelse($movie->categories as $cat)

                            <span class="text-[10px] font-black text-red-400 bg-red-500/10 px-3 py-1 rounded-full uppercase tracking-widest border border-red-500/20">
                                {{ $cat->name }}
                            </span>

                        @empty

                            <span class="text-[10px] text-zinc-500">
                                No Categories
                            </span>

                        @endforelse

                    </div>

                </td>

                
                <td class="px-10 py-6 text-right">

                    <div class="flex justify-end space-x-2">

                        <a href="{{ route('admin.movies.edit', $movie->id) }}" 
                           class="px-5 py-2.5 rounded-xl bg-white/5 text-zinc-400 text-xs font-black uppercase hover:bg-blue-600 hover:text-white transition-all">
                            Edit
                        </a>

                        <form action="{{ route('admin.movies.destroy', $movie->id) }}" method="POST">
                            @csrf 
                            @method('DELETE')

                            <button class="px-5 py-2.5 rounded-xl bg-white/5 text-zinc-400 text-xs font-black uppercase hover:bg-red-600 hover:text-white transition-all">
                                Delete
                            </button>
                        </form>

                    </div>

                </td>

            </tr>

            @empty

            
            <tr>
                <td colspan="3" class="px-10 py-24 text-center">

                    <div class="flex flex-col items-center gap-4">
                        <span class="text-5xl opacity-30">🎬</span>
                        <p class="text-zinc-600 font-bold uppercase tracking-widest text-xs">
                            No movies found in library.
                        </p>
                    </div>

                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection