@extends('layouts.admin')
@section('admin_title', 'Content Management')

@section('admin_content')

<div class="mb-10 animate-page">
        <h1 class="text-6xl font-[900] tracking-tighter text-white">Categories</h1>
</div>


<div class="glass p-8 rounded-[2.5rem] mb-10 border border-white/5 shadow-2xl relative overflow-hidden group">
    <div class="absolute -right-10 -top-10 w-40 h-40 bg-red-600/10 blur-[80px]"></div>
    
    <form action="{{ route('admin.categories.store') }}" method="POST" class="flex flex-col md:flex-row gap-4 items-center">
        @csrf
        <div class="relative flex-grow w-full">
            <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-zinc-500">📂</span>
            <input type="text" name="name" placeholder="Enter new category name..." 
                class="w-full bg-black/40 border border-white/10 rounded-2xl py-4 pl-14 pr-6 text-white focus:border-red-600 focus:ring-1 focus:ring-red-600 outline-none transition-all placeholder:text-zinc-600 font-bold">
        </div>
        <button type="submit" class="w-full md:w-auto bg-red-600 hover:bg-red-700 text-white font-black px-10 py-4 rounded-2xl transition-all active:scale-95 shadow-lg shadow-red-600/20 whitespace-nowrap">
            Add Category
        </button>
    </form>
</div>


<div class="glass rounded-[2.5rem] overflow-hidden border border-white/5 shadow-2xl">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-white/5 border-b border-white/5">
                <th class="px-10 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500"># ID</th>
                <th class="px-10 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500">Category Name</th>
                <th class="px-10 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500">Slug</th>
                <th class="px-10 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-zinc-500 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach($categories as $category)
            <tr class="hover:bg-white/[0.02] transition-all group">
                <td class="px-10 py-6 text-zinc-500 font-mono text-xs">#{{ $category->id }}</td>
                <td class="px-10 py-6">
                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" id="update-form-{{ $category->id }}" class="m-0">
                        @csrf @method('PUT')
                        <input type="text" name="name" value="{{ $category->name }}" 
                            class="bg-transparent border-none p-0 text-lg font-bold text-zinc-300 focus:text-white focus:ring-0 outline-none w-full">
                    </form>
                </td>
                <td class="px-10 py-6">
                    <span class="text-xs font-bold text-zinc-600 italic">/{{ $category->slug }}</span>
                </td>
                <td class="px-10 py-6">
                    <div class="flex justify-end space-x-3">
                        
                        <button type="submit" form="update-form-{{ $category->id }}" 
                            class="px-4 py-2 rounded-xl bg-blue-500/10 text-blue-500 text-xs font-black uppercase tracking-widest hover:bg-blue-500 hover:text-white transition-all">
                            Update
                        </button>

                        
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Archive this category?')">
                            @csrf @method('DELETE')
                            <button class="px-4 py-2 rounded-xl bg-red-500/10 text-red-500 text-xs font-black uppercase tracking-widest hover:bg-red-500 hover:text-white transition-all">
                                Delete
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