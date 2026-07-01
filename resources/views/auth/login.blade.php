<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - AuraPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-black text-white">

<div class="relative min-h-screen w-full flex items-center justify-center px-6 py-20 overflow-hidden">
    
    <!-- Background -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1574267432553-4b4628081c31?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
             class="w-full h-full object-cover opacity-20 scale-110 blur-[2px]" alt="Background">
        <div class="absolute inset-0 bg-gradient-to-b from-black via-transparent to-black"></div>
    </div>

    <!-- Card -->
    <div class="relative z-10 w-full max-w-[450px] bg-black/60 backdrop-blur-xl p-8 md:p-14 rounded-2xl border border-white/10 shadow-2xl animate-fade-in">
        
        <h2 class="text-3xl font-bold mb-8 tracking-tight">Sign In</h2>

        <!-- ERROR -->
        @if(session('fail'))
            <div class="bg-orange-500/20 border border-orange-500 text-orange-200 p-3 rounded-md mb-6 text-sm">
                {{ session('fail') }}
            </div>
        @endif

        <!-- SUCCESS -->
        @if(session('success'))
            <div class="bg-green-500/20 border border-green-500 text-green-200 p-3 rounded-md mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <form action="/login-user" method="POST" class="space-y-6" novalidate>
            @csrf
            
            <!-- EMAIL -->
            <div class="relative group">
                <input type="email" name="email" value="{{ old('email') }}"
                    autocomplete="off"
                    class="w-full p-4 pt-6 bg-zinc-900 border border-zinc-800 rounded-xl text-white placeholder-transparent focus:outline-none focus:border-red-600 focus:ring-1 focus:ring-red-600 transition-all peer"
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
                    class="w-full p-4 pt-6 bg-zinc-900 border border-zinc-800 rounded-xl text-white placeholder-transparent focus:outline-none focus:border-red-600 focus:ring-1 focus:ring-red-600 transition-all peer"
                    placeholder="Password" required>
                <label class="absolute left-4 top-4 text-gray-500 text-sm transition-all 
                    peer-placeholder-shown:top-5 peer-placeholder-shown:text-base 
                    peer-focus:top-2 peer-focus:text-xs peer-focus:text-red-500">
                    Password
                </label>

                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- BUTTON -->
            <button type="submit" 
                class="w-full bg-red-600 hover:bg-red-700 text-white py-4 rounded-xl font-bold text-lg transition duration-300 transform active:scale-95 shadow-lg shadow-red-600/20">
                Sign In
            </button>

            <!-- OPTIONS -->
            <div class="text-sm text-gray-400 mt-4 space-y-2">
                
                <div class="flex justify-between items-center">
                    <!-- Remember -->
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="accent-red-600">
                        <span>Remember me</span>
                    </label>

                    <!-- Forgot -->
                    <a href="/forgot-password" class="hover:underline hover:text-white">
                        Forgot password?
                    </a>
                </div>

                <!-- Help -->
                <div class="text-right">
                    <a href="#" onclick="openHelpModal()" class="hover:underline">
                        Need help?
                    </a>
                </div>

            </div>
        </form>

        <!-- FOOTER -->
        <div class="mt-10 text-gray-500">
            <p>
                New to AuraPlay? 
                <a href="/register" class="text-white hover:underline font-medium">
                    Sign up now.
                </a>
            </p>
        </div>
    </div>
</div>

<!-- HELP MODAL -->
<div id="helpModal" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-50">
    
    <div class="bg-zinc-900 max-w-md w-full p-6 rounded-xl border border-zinc-700 relative">
        
        <button onclick="closeHelpModal()" class="absolute top-3 right-3 text-gray-400 hover:text-white text-xl">✕</button>

        <h2 class="text-xl font-bold mb-4">Need Help?</h2>

        <div class="text-gray-400 text-sm space-y-3">
            <p>If you're having trouble logging in:</p>

            <ul class="list-disc pl-5">
                <li>Check your email and password</li>
                <li>Ensure Caps Lock is off</li>
                <li>Reset your password if needed</li>
            </ul>

            <p class="mt-4">
                Support: <span class="text-white">support@auraplay.com</span>
            </p>
        </div>
    </div>
</div>

<!-- SCRIPT -->
<script>
function openHelpModal(){
    const modal = document.getElementById('helpModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeHelpModal(){
    const modal = document.getElementById('helpModal');
    modal.classList.add('hidden');
}

// close outside click
document.getElementById('helpModal').addEventListener('click', function(e){
    if(e.target === this){
        closeHelpModal();
    }
});
</script>

<!-- ANIMATION -->
<style>
@keyframes fade-in {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
.animate-fade-in {
    animation: fade-in 0.5s ease-out;
}
</style>

</body>
</html>