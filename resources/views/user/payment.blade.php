<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | AuraPlay Elite</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505; }

        .glass-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, rgba(255, 255, 255, 0.01) 100%);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .bg-mesh {
            background-image: radial-gradient(at 0% 0%, rgba(220, 38, 38, 0.15) 0, transparent 50%),
                              radial-gradient(at 100% 100%, rgba(220, 38, 38, 0.08) 0, transparent 50%);
        }

        .premium-glow {
            box-shadow: 0 0 40px rgba(220, 38, 38, 0.1);
        }

        .price-text {
            background: linear-gradient(to bottom, #ffffff 30%, #a1a1aa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-up { animation: slideUp 0.6s ease-out forwards; }
    </style>
</head>

<body class="bg-mesh text-white min-h-screen flex items-center justify-center p-6">

    <div class="glass-card animate-up p-8 md:p-12 rounded-[3rem] w-full max-w-md shadow-2xl relative overflow-hidden">
        
        <div class="text-center mb-10">
            <span class="text-red-600 font-black uppercase tracking-[0.4em] text-[10px] mb-3 block">Secured Checkout</span>
            <h2 class="text-3xl font-[900] tracking-tighter italic">Finalize Access</h2>
        </div>

        <div class="relative bg-black/40 border border-white/5 rounded-[2rem] p-8 mb-8 overflow-hidden">
            <div class="absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-[#050505] rounded-full border border-white/5"></div>
            <div class="absolute -right-3 top-1/2 -translate-y-1/2 w-6 h-6 bg-[#050505] rounded-full border border-white/5"></div>

            <div class="text-center">
                <p class="text-zinc-500 font-black uppercase tracking-widest text-[11px] mb-2">Selected Tier</p>
                <p class="text-2xl font-black mb-1 italic text-red-600 uppercase">{{ $subscription->plan->name }}</p>
                <div class="flex items-center justify-center space-x-2 text-zinc-400 text-xs font-bold mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Full Access for {{ $subscription->plan->duration }} Days</span>
                </div>

                <div class="h-[1px] w-full bg-zinc-800/50 border-dashed border-t mb-6"></div>

                <p class="text-zinc-500 font-black uppercase tracking-widest text-[10px] mb-2">Total Amount</p>
                <h3 class="price-text text-6xl font-black tracking-tighter">
                    ₹{{ $subscription->plan->price }}
                </h3>
            </div>
        </div>

        <form action="{{ route('payment.success', $subscription->id) }}" method="POST">
            @csrf
            <button class="group w-full relative overflow-hidden bg-white text-black hover:bg-red-600 hover:text-white transition-all duration-500 py-6 rounded-2xl font-black uppercase tracking-[0.2em] text-xs shadow-2xl active:scale-95">
                <span class="relative z-10">Process Payment Now</span>
                <div class="absolute inset-0 bg-red-600 translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
            </button>
        </form>

        <div class="mt-8 text-center">
            <div class="flex justify-center items-center space-x-4 opacity-30 grayscale hover:grayscale-0 transition-all duration-500">
                 <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" class="h-3" alt="Visa">
                 <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-5" alt="Mastercard">
                 <img src="https://upload.wikimedia.org/wikipedia/commons/e/e1/UPI-Logo.png" class="h-4" alt="UPI">
            </div>
            <p class="text-[9px] text-zinc-600 font-bold uppercase tracking-widest mt-6">
                 🔒 No real funds will be charged • Demo environment
            </p>
        </div>

    </div>

</body>
</html>