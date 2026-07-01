@extends('layouts.admin')

@section('admin_title', 'Reviews Management')

@section('admin_content')
<div class="flex items-center justify-between mb-10">
    <h1 class="text-6xl font-[900] tracking-tighter text-white flex items-center">
        <span class="mr-4">⭐</span> Reviews
    </h1>
    <div class="text-zinc-500 font-bold tracking-widest uppercase text-xs border-b border-white/10 pb-2">
        Total Feedback: {{ count($reviews) }}
    </div>
</div>

<div class="glass rounded-3xl overflow-hidden border border-white/5">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-white/5 border-b border-white/5">
                <th class="px-8 py-6 text-xs font-black uppercase tracking-[0.2em] text-zinc-400">User</th>
                <th class="px-8 py-6 text-xs font-black uppercase tracking-[0.2em] text-zinc-400">Movie / Title</th>
                <th class="px-8 py-6 text-xs font-black uppercase tracking-[0.2em] text-zinc-400">Rating</th>
                <th class="px-8 py-6 text-xs font-black uppercase tracking-[0.2em] text-zinc-400 text-center">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach($reviews as $review)
            <tr class="hover:bg-white/[0.02] transition-colors group">
                <td class="px-8 py-6">
                    <div class="flex items-center space-x-3">
                        <div class="h-8 w-8 rounded-lg bg-zinc-800 flex items-center justify-center text-xs font-bold text-zinc-400">
                            {{ substr($review->user->name, 0, 1) }}
                        </div>
                        <span class="font-bold text-zinc-200">{{ $review->user->name }}</span>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <div class="flex flex-col">
                        <span class="font-bold text-white">{{ $review->movie->title }}</span>
                        <span class="text-sm text-zinc-500 line-clamp-1 italic">"{{ $review->review }}"</span>
                    </div>
                </td>
                <td class="px-8 py-6">
                    <div class="flex items-center space-x-1">
                        <span class="text-orange-500 font-black">{{ $review->rating }}</span>
                        <span class="text-orange-500/40">★</span>
                    </div>
                </td>
                <td class="px-8 py-6 text-center">
                    <form method="POST" action="{{ route('admin.reviews.delete', $review->id) }}" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="px-4 py-2 rounded-xl bg-red-600/10 text-red-500 border border-red-600/20 text-xs font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all shadow-lg shadow-red-600/0 hover:shadow-red-600/20">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection