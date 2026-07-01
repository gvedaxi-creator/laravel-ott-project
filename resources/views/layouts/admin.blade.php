<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuraPlay Elite | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #050505; color: white; scroll-behavior: smooth; }
        .glass { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.08); }
        .sidebar-active { 
            background: linear-gradient(90deg, rgba(220, 38, 38, 0.15) 0%, rgba(220, 38, 38, 0) 100%); 
            border-left: 4px solid #dc2626; 
            color: white !important;
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: #27272a; border-radius: 10px; }
    </style>
</head>
<body class="flex min-h-screen">

    <aside class="w-72 border-r border-white/5 flex flex-col fixed h-full z-50 bg-[#080808]">
        <div class="p-8">
            <h1 class="text-2xl font-extrabold tracking-tighter text-red-600 uppercase italic">Aura<span class="text-white">Admin</span></h1>
        </div>

        <nav class="flex-grow px-4 space-y-1">
            @php
                $navItems = [
                    ['label' => 'Home', 'icon' => '📊', 'route' => 'admin'],
                    ['label' => 'Categories', 'icon' => '📂', 'route' => 'admin/categories*'],
                    ['label' => 'Movies', 'icon' => '🎬', 'route' => 'admin/movies*'], 
                    ['label' => 'Series', 'icon' => '📺', 'route' => 'admin/series*'],                
                    ['label' => 'Plans', 'icon' => '💳', 'route' => 'admin/plans*'],
                    ['label' => 'Users', 'icon' => '👥', 'route' => 'admin/users*'],
                    ['label' => 'Reviews', 'icon' => '⭐', 'route' => 'admin/reviews*'],
                ];
            @endphp

            @foreach($navItems as $item)
            <a href="/{{ explode('*', $item['route'])[0] }}" 
               class="flex items-center space-x-4 px-6 py-4 rounded-xl transition-all group {{ request()->is($item['route']) ? 'sidebar-active' : 'text-zinc-500 hover:text-white hover:bg-white/5' }}">
                <span class="text-xl group-hover:scale-110 transition-transform">{{ $item['icon'] }}</span>
                <span class="font-bold tracking-tight">{{ $item['label'] }}</span>
            </a>
            @endforeach
        </nav>

        <div class="p-6">
            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="flex items-center justify-center space-x-2 w-full py-4 rounded-2xl bg-zinc-900 hover:bg-red-600/10 hover:text-red-500 border border-white/5 transition-all font-bold group">
                    <span class="group-hover:translate-x-1 transition-transform">Logout ➔</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-grow ml-72">
        <header class="sticky top-0 z-40 flex justify-between items-center px-12 py-6 glass border-x-0 border-t-0">
            <div>
                <h2 class="text-sm font-black uppercase tracking-[0.3em] text-zinc-500">@yield('admin_title', 'Overview')</h2>
            </div>
            
            <div class="flex items-center space-x-6">
                <a href="{{ url('admin/') }}" class="group flex items-center space-x-2 px-4 py-2 rounded-xl bg-white/5 border border-white/5 hover:bg-white/10 hover:border-white/10 transition-all">
                    <span class="text-lg group-hover:-translate-x-1 transition-transform">🏠</span>
                    <span class="text-xs font-black uppercase tracking-widest text-zinc-400 group-hover:text-white">Home</span>
                </a>

                <button class="relative p-2 text-zinc-400 hover:text-white transition">
                    <span>🔔</span>
                    <span class="absolute top-1 right-1 w-2 h-2 bg-red-600 rounded-full border-2 border-[#080808]"></span>
                </button>
                <div class="h-10 w-10 rounded-xl bg-gradient-to-tr from-red-600 to-orange-500 flex items-center justify-center font-black shadow-lg shadow-red-600/20">
                    A
                </div>
            </div>
        </header>

        <div class="p-12">
            @yield('admin_content')
        </div>
    </main>

</body>
</html>