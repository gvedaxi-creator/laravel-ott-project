<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AuraPlay Elite')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #000; 
            color: white;
        }

        .nav-glass {
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .nav-link {
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.25em;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .logo-glow {
            text-shadow: 0 0 15px rgba(220, 38, 38, 0.4);
        }
    </style>
</head>

<body class="antialiased">

{{-- Hide header on player page --}}
@if(!Route::is('movie.player'))
<header class="fixed w-full z-[1000] nav-glass px-8 md:px-14 py-6 flex justify-between items-center">
    <div class="flex items-center gap-14">
        <a href="/user/home" class="logo-glow text-red-600 text-3xl font-[900] tracking-tighter italic transition-all hover:text-white">
            AURAPLAY
        </a>
        <nav class="hidden md:flex gap-10">
            <a href="/user/home" class="nav-link text-white hover:text-red-600">Home</a>
            <a href="{{ route('my.list') }}" class="nav-link text-zinc-400 hover:text-white">My List</a>
        </nav>
    </div>

    <div class="flex gap-8 items-center">
        <form action="{{ route('movie.search') }}" method="GET" class="relative">
            <input type="text" name="q" placeholder="Search movies..."
                class="bg-black border border-white/20 text-white text-sm px-4 py-2 pr-10 rounded-full focus:outline-none focus:border-red-600 transition w-40 focus:w-56">
            <button type="submit" class="absolute right-3 top-2 text-zinc-400 hover:text-white">🔍</button>
        </form>

        <div class="flex items-center gap-4 group cursor-pointer border-l border-white/10 pl-8">
            <div class="bg-gradient-to-br from-red-600 to-red-900 w-10 h-10 flex items-center justify-center rounded-xl font-black text-xs shadow-lg group-hover:rotate-3 transition-transform">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div class="hidden lg:block">
                <p class="text-[9px] text-red-500 font-black uppercase tracking-widest leading-none mb-1">Elite Member</p>
                <a href="/user/profile" class="text-xs font-bold hover:text-red-500">{{ auth()->user()->name ?? 'User' }}</a>
            </div>
        </div>

        <form action="/logout" method="POST" class="m-0">
            @csrf
            <button type="submit" class="nav-link text-zinc-500 hover:text-red-600">Logout</button>
        </form>
    </div>
</header>
@endif

<main class="min-h-screen">
    @yield('content')
</main>

{{-- Hide footer on player page --}}
@if(!Route::is('movie.player'))
<footer class="bg-zinc-950 border-t border-white/5 px-8 md:px-14 py-16 mt-20">
    <div class="flex flex-col md:flex-row justify-between items-center gap-8 opacity-50">
        <p class="text-[10px] font-black uppercase tracking-[0.3em]">© 2026 AuraPlay Elite Cinematic</p>
        <div class="flex gap-8">
            <a href="#" class="text-[10px] font-black uppercase tracking-widest hover:text-red-600">Help Center</a>
            <a href="#" class="text-[10px] font-black uppercase tracking-widest hover:text-red-600">Terms of Use</a>
        </div>
    </div>
</footer>
@endif

</body>
</html>