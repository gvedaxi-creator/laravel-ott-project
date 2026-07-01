<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Verification | AuraPlay Elite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">

    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #050505; 
        }

        .glass-panel {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, rgba(255, 255, 255, 0.01) 100%);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .bg-mesh {
            background-image: radial-gradient(at 0% 0%, rgba(220, 38, 38, 0.15) 0, transparent 50%),
                              radial-gradient(at 100% 100%, rgba(220, 38, 38, 0.1) 0, transparent 50%);
        }

        .otp-input:focus {
            border-color: #dc2626;
            box-shadow: 0 0 20px rgba(220, 38, 38, 0.2);
            outline: none;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-verify {
            animation: fadeIn 0.6s ease-out forwards;
        }
    </style>
</head>

<body class="bg-mesh text-white min-h-screen flex items-center justify-center p-6">

    <div class="glass-panel animate-verify p-10 md:p-12 rounded-[2.5rem] w-full max-w-md text-center shadow-2xl relative overflow-hidden">
        
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-red-600 to-transparent opacity-50"></div>

        <div class="mb-10">
            <div class="w-16 h-16 bg-red-600/10 text-red-600 rounded-2xl flex items-center justify-center mx-auto mb-6 border border-red-600/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h2 class="text-3xl font-black tracking-tighter mb-2 italic">Verify Identity</h2>
            <p class="text-zinc-500 text-sm font-medium">We've sent a 6-digit code to your inbox.</p>
        </div>

        @if(session('error'))
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-3 rounded-xl mb-6 text-sm font-bold flex items-center justify-center">
                <span class="mr-2">✕</span> {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 p-3 rounded-xl mb-6 text-sm font-bold flex items-center justify-center">
                <span class="mr-2">✓</span> {{ session('success') }}
            </div>
        @endif

        <form action="/verify-otp" method="POST" class="space-y-6">
            @csrf

            <div class="relative group">
                <input type="text" name="otp" maxlength="6" required autoFocus
                    class="otp-input w-full text-center text-3xl font-black tracking-[12px] p-5 bg-black/40 border border-zinc-800 rounded-2xl transition-all duration-300 placeholder:text-zinc-800"
                    placeholder="000000">
                <div class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-0 h-[2px] bg-red-600 transition-all duration-500 group-focus-within:w-1/2"></div>
            </div>

            <button type="submit" class="w-full bg-white text-black hover:bg-red-600 hover:text-white font-black py-5 rounded-2xl transition-all duration-300 active:scale-95 shadow-xl shadow-black/40 uppercase tracking-widest text-xs">
                Confirm Verification
            </button>
        </form>

        <div class="mt-10 pt-8 border-t border-zinc-800/50">
            <p class="text-zinc-500 text-xs font-bold uppercase tracking-widest">
                Didn’t receive the code? 
                <a href="/resend-otp" class="text-red-500 ml-1 hover:text-red-400 transition-colors">Resend OTP</a>
            </p>
        </div>

    </div>

</body>
</html> 