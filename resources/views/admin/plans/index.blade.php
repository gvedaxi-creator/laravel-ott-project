@extends('layouts.admin')
@section('admin_title', 'Subscription Plans')

@section('admin_content')

<div class="flex justify-between items-center mb-10">
    <h1 class="text-6xl font-[900] tracking-tighter text-white flex items-center">
        <span class="mr-4 text-5xl">💳</span> Plans
    </h1>
    <a href="{{ route('admin.plans.create') }}" 
       class="bg-red-600 hover:bg-red-700 text-white font-black px-8 py-4 rounded-2xl transition-all active:scale-95 shadow-lg shadow-red-600/20 flex items-center">
       + Add Plan
    </a>
</div>

<div class="glass rounded-[2rem] overflow-hidden border border-white/5 shadow-2xl">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-white/5 border-b border-white/5 text-zinc-500 text-[10px] font-black uppercase tracking-[0.2em]">
                <th class="px-10 py-6">Tier Name</th>
                <th class="px-10 py-6">Pricing</th>
                <th class="px-10 py-6">Duration</th>
                <th class="px-10 py-6 text-center">Specs (Quality/Screens)</th>
                <th class="px-10 py-6 text-right">Management</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($plans as $plan)
            <tr class="hover:bg-white/[0.02] transition-all group">
                <td class="px-10 py-6">
                    <h3 class="text-xl font-bold text-white mb-1 tracking-tight">{{ $plan->name }}</h3>
                    <span class="{{ $plan->ads ? 'text-green-500 bg-green-500/10' : 'text-zinc-500 bg-white/5' }} text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">
                        {{ $plan->ads ? 'Ad-Free' : 'Ad-Supported' }}
                    </span>
                </td>
                <td class="px-10 py-6 font-black text-2xl text-white">
                    <span class="text-sm text-zinc-500 font-medium">₹</span>{{ $plan->price }}
                </td>
                <td class="px-10 py-6 font-bold text-zinc-400">
                    {{ $plan->duration }} <span class="text-[10px] uppercase text-zinc-600 tracking-tighter">Days</span>
                </td>
                <td class="px-10 py-6 text-center">
                    <div class="flex flex-col items-center space-y-1">
                        <span class="text-xs font-black text-red-500 uppercase tracking-tighter">{{ $plan->video_quality }}</span>
                        <span class="text-[10px] text-zinc-600 font-bold uppercase">{{ $plan->screens }} Screens</span>
                    </div>
                </td>
                <td class="px-10 py-6 text-right">
                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('admin.plans.edit', $plan->id) }}" 
                           class="px-5 py-2.5 rounded-xl bg-white/5 text-zinc-400 text-xs font-black uppercase hover:bg-blue-600 hover:text-white transition-all">
                            Edit
                        </a>
                        <form action="{{ route('admin.plans.destroy', $plan->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="px-5 py-2.5 rounded-xl bg-white/5 text-zinc-400 text-xs font-black uppercase hover:bg-red-600 hover:text-white transition-all">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-10 py-24 text-center">
                    <p class="text-zinc-600 font-bold uppercase tracking-widest text-xs">No active subscription plans.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection