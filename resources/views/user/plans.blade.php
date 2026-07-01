<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Access | AuraPlay Elite</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505; }

        .glass {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, rgba(255, 255, 255, 0.01) 100%);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .premium-glow {
            box-shadow: 0 0 50px rgba(220, 38, 38, 0.15);
            border-color: rgba(220, 38, 38, 0.4) !important;
        }

        .card-hover {
            transition: all 0.5s cubic-bezier(0.2, 1, 0.3, 1);
        }

        .card-hover:hover {
            transform: translateY(-20px);
            border-color: rgba(220, 38, 38, 0.6);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5), 0 0 40px rgba(220, 38, 38, 0.1);
        }

        .bg-mesh {
            background-image: radial-gradient(at 0% 0%, rgba(220, 38, 38, 0.18) 0, transparent 50%),
                              radial-gradient(at 100% 100%, rgba(220, 38, 38, 0.12) 0, transparent 50%);
        }

        /* Subtle button animation */
        .btn-slide {
            transition: all 0.4s ease;
        }
        .btn-slide:hover {
            letter-spacing: 2px;
        }
    </style>
</head>

<body class="text-white bg-mesh min-h-screen selection:bg-red-600 selection:text-white">

<div class="container mx-auto px-6 py-24">

    <div class="text-center max-w-3xl mx-auto mb-20">
        <span class="text-red-600 font-black uppercase tracking-[0.4em] text-[10px] mb-4 block">AuraPlay Membership</span>
        <h1 class="text-6xl md:text-7xl font-[900] tracking-tighter mb-8 leading-[0.9]">
            Choose Your <br><span class="text-red-600 italic">Cinematic</span> Journey
        </h1>
        <p class="text-zinc-500 font-medium text-lg leading-relaxed max-w-xl mx-auto">
            From mobile viewing to a complete 4K home theater experience, unlock the plan that fits your lifestyle.
        </p>
    </div>

    @if(session('success'))
        <div class="max-w-md mx-auto mb-12 flex items-center justify-center space-x-3 bg-red-600/10 border border-red-600/20 text-red-500 p-4 rounded-2xl animate-pulse">
            <span class="text-xl">⭐</span>
            <p class="font-bold tracking-tight text-sm uppercase italic">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-8 max-w-6xl mx-auto items-stretch">

        @foreach($plans as $plan)
        <div class="glass card-hover relative p-12 rounded-[3rem] flex flex-col {{ $plan->name == 'Standard' ? 'premium-glow lg:scale-105 z-10' : 'opacity-80 hover:opacity-100' }}">
            
            @if($plan->name == 'Standard')
                <div class="absolute -top-5 left-1/2 -translate-x-1/2 bg-red-600 text-white text-[9px] font-black uppercase tracking-[0.2em] px-8 py-2.5 rounded-full shadow-2xl shadow-red-600/50">
                    Most Popular
                </div>
            @endif

            <div class="mb-10 text-center">
                <h2 class="text-zinc-500 font-black uppercase tracking-[0.3em] text-[11px] mb-6">
                    {{ $plan->name }}
                </h2>
                <div class="flex items-start justify-center">
                    <span class="text-2xl font-black mt-2 mr-1">₹</span>
                    <span class="text-7xl font-black tracking-tighter">{{ $plan->price }}</span>
                </div>
                <p class="text-zinc-600 font-bold mt-2 text-xs uppercase tracking-widest">Valid for {{ $plan->duration }} Days</p>
            </div>

            <ul class="text-sm space-y-6 mb-12 flex-grow">
                <li class="flex items-center text-zinc-300">
                    <div class="w-6 h-6 bg-red-600/10 text-red-500 rounded-lg flex items-center justify-center mr-4 text-[10px] border border-red-600/20">✓</div>
                    Unlimited Movies & Series
                </li>
                
                <li class="flex items-center text-zinc-300">
                    <div class="w-6 h-6 bg-red-600/10 text-red-500 rounded-lg flex items-center justify-center mr-4 text-[10px] border border-red-600/20">✓</div>
                    Watch on any device
                </li>

                <li class="flex items-center text-zinc-300">
                    <div class="w-6 h-6 bg-red-600/10 text-red-500 rounded-lg flex items-center justify-center mr-4 text-[10px] border border-red-600/20">✓</div>
                    @if($plan->name == 'Premium')
                        Ultra HD 4K + HDR
                    @elseif($plan->name == 'Standard')
                        Full HD 1080p
                    @else
                        HD 720p Streaming
                    @endif
                </li>

                @php 
                    $hasAdsFree = in_array($plan->name, ['Standard', 'Premium']);
                @endphp
                
                <li class="flex items-center {{ $hasAdsFree ? 'text-zinc-100 font-bold' : 'text-zinc-700' }}">
                    @if($hasAdsFree)
                        <div class="w-6 h-6 bg-red-600 text-white rounded-lg flex items-center justify-center mr-4 text-[10px] shadow-lg shadow-red-600/20">✓</div>
                        Ad-Free Experience
                    @else
                        <div class="w-6 h-6 bg-zinc-900 text-zinc-700 rounded-lg flex items-center justify-center mr-4 text-[10px] border border-zinc-800">✕</div>
                        <span class="line-through">Ad-Free Experience</span>
                    @endif
                </li>
            </ul>

            <form action="{{ route('select.plan') }}" method="POST" class="mt-auto">
                @csrf
                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                <button class="btn-slide w-full bg-white text-black font-black py-6 rounded-[1.5rem] transition-all hover:bg-red-600 hover:text-white active:scale-95 shadow-xl shadow-black/40 uppercase tracking-widest text-[11px]">
                    Select This Plan
                </button>
            </form>
        </div>
        @endforeach

    </div>

    <div class="mt-24 text-center">
        <div class="inline-flex items-center space-x-8 px-10 py-4 glass rounded-full opacity-60">
             <span class="text-[10px] font-black tracking-[0.2em] text-zinc-400">VISA</span>
             <span class="text-[10px] font-black tracking-[0.2em] text-zinc-400">MASTERCARD</span>
             <span class="text-[10px] font-black tracking-[0.2em] text-zinc-400">UPI</span>
             <span class="text-[10px] font-black tracking-[0.2em] text-zinc-400">PAYPAL</span>
        </div>
        <p class="mt-8 text-zinc-700 text-[10px] font-bold uppercase tracking-[0.5em]">
            Elite Encryption • Cancel Anytime • Priority Global Support
        </p>
    </div>

</div>

</body>
</html>