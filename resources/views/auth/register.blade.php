<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - AuraPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-black text-white">

<div class="relative min-h-screen w-full flex items-center justify-center px-6 py-20 overflow-hidden">
    
    <!-- Background -->
    <div class="absolute inset-0 z-0 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1509248961158-e54f6934749c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
             class="w-full h-full object-cover opacity-20 scale-110 blur-[3px] animate-slow-zoom">
        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-black"></div>
    </div>

    <!-- Card -->
    <div class="relative z-10 w-full max-w-[500px] bg-black/70 backdrop-blur-2xl p-8 md:p-12 rounded-3xl border border-white/5 shadow-[0_0_50px_rgba(229,9,20,0.1)] animate-fade-in">
        
        <!-- Heading -->
        <div class="mb-10">
            <h2 class="text-4xl font-black">
                Join <span class="text-red-600">Aura</span>Play
            </h2>
            <p class="text-gray-400 mt-2 text-sm">
                Create an account to start your journey.
            </p>
        </div>

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="bg-red-600/10 border border-red-600/50 text-red-400 p-4 rounded-lg mb-6 text-xs">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM -->
        <form action="/register-user" method="POST" class="space-y-5" novalidate>
            @csrf
            
            <!-- NAME -->
            <div class="relative group">
                <input type="text" name="name" value="{{ old('name') }}"
                    autocomplete="off"
                    class="w-full p-4 pt-6 bg-zinc-900 border border-zinc-800 rounded-xl text-white placeholder-transparent focus:outline-none focus:border-red-600 focus:ring-1 focus:ring-red-600 peer transition-all"
                    placeholder="Full Name" required>
                <label class="absolute left-4 top-4 text-gray-500 text-sm transition-all 
                    peer-placeholder-shown:top-5 peer-placeholder-shown:text-base 
                    peer-focus:top-2 peer-focus:text-xs peer-focus:text-red-500">
                    Full Name
                </label>

                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- EMAIL -->
            <div class="relative group">
                <input type="email" name="email" value="{{ old('email') }}"
                    autocomplete="off"
                    class="w-full p-4 pt-6 bg-zinc-900 border border-zinc-800 rounded-xl text-white placeholder-transparent focus:outline-none focus:border-red-600 focus:ring-1 focus:ring-red-600 peer transition-all"
                    placeholder="Email" required>
                <label class="absolute left-4 top-4 text-gray-500 text-sm transition-all 
                    peer-placeholder-shown:top-5 peer-placeholder-shown:text-base 
                    peer-focus:top-2 peer-focus:text-xs peer-focus:text-red-500">
                    Email Address
                </label>

                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- PASSWORD -->
            <div class="relative group">
                <input type="password" name="password"
                    autocomplete="new-password"
                    class="w-full p-4 pt-6 bg-zinc-900 border border-zinc-800 rounded-xl text-white placeholder-transparent focus:outline-none focus:border-red-600 focus:ring-1 focus:ring-red-600 peer transition-all"
                    placeholder="Password" required>
                <label class="absolute left-4 top-4 text-gray-500 text-sm transition-all 
                    peer-placeholder-shown:top-5 peer-placeholder-shown:text-base 
                    peer-focus:top-2 peer-focus:text-xs peer-focus:text-red-500">
                    Password (min. 6 characters)
                </label>

                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- TERMS -->
            <div class="py-2 text-xs text-gray-400">
                <label class="flex items-start space-x-2 cursor-pointer">
                    <input type="checkbox" required class="mt-1 accent-red-600">
                    <span>
                        I agree to the 
                        <a href="#" onclick="openModal('terms')" class="text-white underline">Terms of Use</a> 
                        and 
                        <a href="#" onclick="openModal('privacy')" class="text-white underline">Privacy Policy</a>.
                    </span>
                </label>
            </div>

            <!-- BUTTON -->
            <button type="submit"
                class="w-full bg-red-600 hover:bg-red-700 py-4 rounded-xl font-bold text-lg transition transform active:scale-95 shadow-xl shadow-red-600/20">
                Start Membership
            </button>
        </form>

        <!-- FOOTER -->
        <div class="mt-8 text-center text-gray-500">
            Already a member?
            <a href="/login" class="text-white hover:text-red-500 font-bold">Sign In</a>
        </div>
    </div>
</div>

<!-- MODAL -->
<div id="modal" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-50">
    <div class="bg-zinc-900 max-w-lg w-full p-6 rounded-xl relative border border-zinc-700">
        
        <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-400 hover:text-white text-xl">✕</button>

        <h2 id="modalTitle" class="text-2xl font-bold mb-4"></h2>

        <div id="modalContent" class="text-gray-400 text-sm space-y-3 max-h-[300px] overflow-y-auto"></div>
    </div>
</div>

<!-- STYLES -->
<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes slow-zoom {
    from { transform: scale(1); }
    to { transform: scale(1.15); }
}
.animate-fade-in { animation: fade-in 0.6s ease-out; }
.animate-slow-zoom { animation: slow-zoom 20s infinite alternate linear; }
</style>

<!-- SCRIPT -->
<script>
function openModal(type){
    const modal = document.getElementById('modal');
    const title = document.getElementById('modalTitle');
    const content = document.getElementById('modalContent');

    if(type === 'terms'){
        title.innerText = "Terms of Use";
        content.innerHTML = `
            <p>This is a demo OTT platform created for educational purposes.</p>
            <ul class="list-disc pl-5">
                <li>No real payments are processed</li>
                <li>This project is for learning only</li>
                <li>Content is for demo purpose</li>
            </ul>
        `;
    }

    if(type === 'privacy'){
        title.innerText = "Privacy Policy";
        content.innerHTML = `
            <p>Your privacy is important to us.</p>
            <ul class="list-disc pl-5">
                <li>No personal data is shared</li>
                <li>No tracking or analytics used</li>
                <li>This is a demo project</li>
            </ul>
        `;
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal(){
    document.getElementById('modal').classList.add('hidden');
}

// Close on outside click
document.getElementById('modal').addEventListener('click', function(e){
    if(e.target === this){
        closeModal();
    }
});
</script>

</body>
</html>