@extends('layouts.admin')
@section('admin_title', 'Add Movie')

@section('admin_content')

<div class="mb-8">
    <a href="{{ route('admin.movies.index') }}" class="text-zinc-500 hover:text-white transition font-black text-[10px] uppercase tracking-[0.3em]">
        ← Return to Library
    </a>
</div>

<div class="glass p-12 rounded-[2.5rem] border border-white/5 shadow-2xl max-w-5xl">
    
    <h1 class="text-4xl font-[900] tracking-tighter text-white mb-10">
        New Movie
    </h1>
    
    <form id="movieUploadForm" action="{{ route('admin.movies.store') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
        @csrf

        <div class="space-y-3">
            <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">Title</label>
            <input type="text" name="title" placeholder="Enter movie title" required
                class="w-full bg-black border border-white/10 rounded-2xl py-4 px-6 text-white focus:border-red-600 outline-none font-bold transition-all">
        </div>

        <div class="space-y-4">
            <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">Categories</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($categories as $cat)
                    <label class="flex items-center gap-3 bg-white/5 border border-white/10 px-4 py-3 rounded-xl cursor-pointer hover:border-red-600 transition">
                        <input type="checkbox" name="categories[]" value="{{ $cat->id }}" class="accent-red-600 w-4 h-4">
                        <span class="text-sm font-bold text-white">{{ $cat->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="space-y-3">
            <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">Description</label>
            <textarea name="description" rows="4" placeholder="Brief plot summary..."
                class="w-full bg-black border border-white/10 rounded-2xl py-4 px-6 text-white focus:border-red-600 outline-none font-medium"></textarea>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <div class="space-y-3">
                <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">Movie Poster</label>
                <input type="file" name="poster" id="posterInput" required
                    class="w-full bg-white/5 border border-white/10 rounded-2xl py-3 px-4 text-xs text-zinc-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-red-600 file:text-white">
            </div>

            <div class="space-y-3">
                <label class="text-[10px] font-black uppercase tracking-widest text-zinc-500 ml-1">Video File</label>
                <input type="file" name="video" id="videoInput" required
                    class="w-full bg-white/5 border border-white/10 rounded-2xl py-3 px-4 text-xs text-zinc-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-zinc-800 file:text-white">
            </div>
        </div>

        <div id="progressContainer" class="hidden space-y-4 bg-white/5 p-6 rounded-2xl border border-white/10">
            <div class="flex justify-between items-center">
                <span id="statusLabel" class="text-[10px] font-black uppercase tracking-widest text-red-600">Uploading Assets...</span>
                <span id="progressPercent" class="text-[10px] font-black text-white">0%</span>
            </div>
            <div class="w-full bg-white/10 rounded-full h-2 overflow-hidden">
                <div id="progressBar" class="bg-red-600 h-full w-0 transition-all duration-300"></div>
            </div>
        </div>

        <button type="submit" id="submitBtn"
            class="w-full bg-red-600 hover:bg-red-700 text-white font-black py-5 rounded-2xl transition-all shadow-xl shadow-red-600/20 active:scale-[0.98] uppercase tracking-widest text-sm">
            Add Movie to Library
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    document.getElementById('movieUploadForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);
        const btn = document.getElementById('submitBtn');
        const progressContainer = document.getElementById('progressContainer');
        const progressBar = document.getElementById('progressBar');
        const progressPercent = document.getElementById('progressPercent');
        const statusLabel = document.getElementById('statusLabel');

        // Disable UI
        btn.disabled = true;
        btn.innerHTML = "Processing...";
        btn.classList.add('opacity-50', 'cursor-not-allowed');
        progressContainer.classList.remove('hidden');

        axios.post(form.action, formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
            onUploadProgress: function(progressEvent) {
                const percentCompleted = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                
                progressBar.style.width = percentCompleted + '%';
                progressPercent.innerText = percentCompleted + '%';

                if(percentCompleted === 100) {
                    statusLabel.innerText = "Processing Files (Please wait)...";
                    statusLabel.classList.replace('text-red-600', 'text-green-500');
                }
            }
        })
        .then(response => {
            // Success
            window.location.href = "{{ route('admin.movies.index') }}";
        })
        .catch(error => {
            btn.disabled = false;
            btn.innerHTML = "Add Movie to Library";
            btn.classList.remove('opacity-50', 'cursor-not-allowed');
            
            if (error.response && error.response.status === 422) {
                alert('Validation Error: Check your file formats and sizes.');
            } else {
                alert('Something went wrong. Check your server upload limits (php.ini).');
            }
            console.error(error);
        });
    });
</script>

@endsection