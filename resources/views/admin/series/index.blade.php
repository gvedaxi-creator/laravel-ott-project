@extends('layouts.admin')

@section('admin_title', 'Manage Series')

@section('admin_content')
<div class="flex items-center justify-between mb-10">
    <div>
        {{-- Clean White Heading --}}
        <h1 class="text-6xl font-[900] tracking-tighter text-white flex items-center uppercase">
            <span class="mr-4 text-5xl">📺</span> Series
        </h1>
        <p class="text-[10px] text-zinc-500 font-bold uppercase tracking-[0.3em] mt-2 ml-1">
            Total Collections: {{ $series->count() }}
        </p>
    </div>

    <a href="{{ route('admin.series.create') }}" 
       class="bg-red-600 hover:bg-red-700 text-white px-8 py-4 rounded-2xl font-black uppercase tracking-widest text-[10px] transition-all duration-300 flex items-center gap-3 shadow-lg shadow-red-600/20 active:scale-95">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
        </svg>
        Add New Series
    </a>
</div>

<div class="glass rounded-[2rem] overflow-hidden border border-white/5 shadow-2xl">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-white/[0.02] border-b border-white/5">
                <th class="px-8 py-7 text-xs font-black uppercase tracking-[0.2em] text-zinc-500">Preview</th>
                <th class="px-8 py-7 text-xs font-black uppercase tracking-[0.2em] text-zinc-500">Series Title</th>
                <th class="px-8 py-7 text-xs font-black uppercase tracking-[0.2em] text-zinc-500">Status</th>
                <th class="px-8 py-7 text-xs font-black uppercase tracking-[0.2em] text-zinc-500 text-right pr-12">Control</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach($series as $s)
            <tr class="transition-colors border-white/5">
                {{-- Thumbnail --}}
                <td class="px-8 py-6">
                    <div class="w-16 h-22 bg-zinc-900 rounded-xl overflow-hidden border border-white/10 shadow-2xl">
                        @if($s->thumbnail)
                            <img src="{{ asset('storage/'.$s->thumbnail) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-red-600 font-black italic text-[10px] bg-zinc-900">N/A</div>
                        @endif
                    </div>
                </td>

                {{-- Title --}}
                <td class="px-8 py-6">
                    <div class="flex flex-col">
                        <span class="text-xl font-bold text-white tracking-tight">{{ $s->title }}</span>
                        <span class="text-[9px] font-black uppercase tracking-[0.2em] text-zinc-600 mt-1">AuraPlay Original Series</span>
                    </div>
                </td>

                {{-- Status --}}
                <td class="px-8 py-6">
                    <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-zinc-900/50 border border-white/5">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-600 mr-2 shadow-[0_0_8px_#dc2626]"></span>
                        <span class="text-[10px] font-black uppercase tracking-widest text-zinc-400">
                            {{ $s->seasons->count() ?? 0 }} Seasons
                        </span>
                    </div>
                </td>

                {{-- Upgraded Action Buttons --}}
                <td class="px-8 py-6 text-right pr-12">
                    <div class="flex justify-end items-center gap-3">
                        <a href="{{ route('admin.series.show', $s->id) }}" 
                           class="mr-4 text-[10px] font-black uppercase tracking-widest text-zinc-500 hover:text-white transition-all">
                            Manage
                        </a>

                        {{-- Edit Button: Only this hovers red --}}
                        <a href="{{ route('admin.series.edit', $s->id) }}" 
                           class="p-3.5 bg-white/5 hover:bg-red-600 text-zinc-400 hover:text-white rounded-2xl transition-all border border-white/5 hover:border-red-600 active:scale-95 shadow-lg group">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </a>

                        {{-- Delete Button: Only this hovers red --}}
                        <form method="POST" action="{{ route('admin.series.delete', $s->id) }}" onsubmit="return confirm('Archive this entire series?');" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="p-3.5 bg-white/5 hover:bg-red-600 text-zinc-400 hover:text-white rounded-2xl transition-all border border-white/5 hover:border-red-600 active:scale-95 shadow-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection