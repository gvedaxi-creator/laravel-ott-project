@extends('layouts.admin')
@section('admin_title', 'Manage Users')
@section('admin_content')

<div class="px-8 py-6 max-w-7xl mx-auto">
    {{-- HEADER SECTION --}}
    <div class="flex justify-between items-end mb-10">
        <div>
            <h2 class="text-5xl font-[900] tracking-tighter italic uppercase text-white leading-none">
                <span class="text-red-600">User</span> Base
            </h2>
            <p class="text-[10px] text-zinc-500 font-black uppercase tracking-[0.3em] mt-3 ml-1">
                Total Members: {{ $users->total() }}
            </p>
        </div>

        <div class="flex gap-4">
            <div class="h-12 w-[1px] bg-white/10 hidden md:block"></div>
            <div class="text-right">
                <p class="text-[10px] font-black uppercase text-zinc-500 tracking-widest">Active Status</p>
                <p class="text-sm font-bold text-white italic uppercase tracking-tighter">Verified Library</p>
            </div>
        </div>
    </div>

    {{-- USERS TABLE CARD --}}
    <div class="bg-zinc-950/50 border border-white/5 rounded-[2.5rem] overflow-hidden backdrop-blur-sm shadow-2xl">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/5 border-b border-white/5">
                    <th class="px-10 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400">Identity</th>
                    <th class="px-10 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400">Email Address</th>
                    <th class="px-10 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400">Status</th>
                    <th class="px-10 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-400 text-right">Access Control</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($users as $user)
                    {{-- Secondary check to ensure admin is hidden --}}
                    @if($user->email === 'admin@auraplay.com')
                        @continue
                    @endif

                    <tr class="group hover:bg-white/[0.02] transition-all">
                        <td class="px-10 py-5">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-zinc-800 to-zinc-900 border border-white/10 flex items-center justify-center font-black text-xs text-white group-hover:border-red-600/50 transition-all">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span class="text-sm font-bold text-white tracking-tight uppercase italic">{{ $user->name }}</span>
                            </div>
                        </td>

                        <td class="px-10 py-5">
                            <span class="text-xs font-medium text-zinc-500 group-hover:text-zinc-300 transition-colors">{{ $user->email }}</span>
                        </td>

                        <td class="px-10 py-5">
                            @if($user->is_active)
                                <span class="px-3 py-1 bg-green-500/10 text-green-500 text-[9px] font-black uppercase rounded-full border border-green-500/20">
                                    ● Active
                                </span>
                            @else
                                <span class="px-3 py-1 bg-red-600/10 text-red-600 text-[9px] font-black uppercase rounded-full border border-red-600/20">
                                    ● Blocked
                                </span>
                            @endif
                        </td>

                        <td class="px-10 py-5 text-right">
                            <div class="flex justify-end items-center gap-3">
                                <a href="{{ route('admin.users.show', $user->id) }}" 
                                   class="text-[9px] font-black uppercase tracking-widest text-zinc-500 hover:text-white transition">
                                    View Profile
                                </a>

                                <form method="POST" action="{{ route('admin.users.toggle', $user->id) }}" class="m-0">
                                    @csrf
                                    <button class="px-4 py-2 rounded-lg text-[9px] font-black uppercase tracking-widest transition-all {{ $user->is_active ? 'bg-zinc-900 text-zinc-400 hover:bg-red-600 hover:text-white' : 'bg-red-600 text-white hover:bg-white hover:text-black' }}">
                                        {{ $user->is_active ? 'Block' : 'Unblock' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-24 text-center">
                        <p class="text-zinc-600 font-black uppercase tracking-[0.4em] text-xs">No users registered in the database</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-8 pagination-custom">
        {{ $users->links() }}
    </div>
</div>

<style>
    .pagination-custom nav svg { width: 20px; }
    .pagination-custom nav div { color: #52525b; font-weight: 800; font-size: 10px; text-transform: uppercase; letter-spacing: 0.1em; }
    .pagination-custom span[aria-current="page"] span { background-color: #dc2626 !important; border-color: #dc2626 !important; border-radius: 8px; }
    .pagination-custom a, .pagination-custom span { border-radius: 8px; background-color: #0c0c0e !important; border-color: rgba(255,255,255,0.05) !important; color: #a1a1aa !important; }
</style>

@endsection