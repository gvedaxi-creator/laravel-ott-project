@extends('layouts.admin')
@section('admin_title', 'System Insights')

@section('admin_content')


<div class="mb-12">
    
    <div class="flex justify-between items-end">
        <div>
            <h1 class="text-6xl font-[900] tracking-tighter text-white">Dashboard</h1>
            <p class="text-zinc-500 mt-3 font-medium text-lg">Platform performance for the <span class="text-white">last 6 months</span>.</p>
        </div>
        <div class="flex space-x-3">
            <button class="glass px-6 py-3 rounded-xl text-xs font-bold hover:bg-white/10 transition">Download Report</button>
            <div class="glass px-6 py-3 rounded-xl flex items-center space-x-3">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                </span>
                <span class="text-[10px] font-black uppercase tracking-widest text-zinc-300">Live</span>
            </div>
        </div>
    </div>
</div>


<div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-12">
    @php
        $stats = [
            ['label' => 'Total Movies', 'value' => $totalMovies, 'sub' => '↑ '.$weeklyMovies.' new', 'color' => 'red'],
            ['label' => 'Total Users', 'value' => $totalUsers, 'sub' => '↑ '.$weeklyUsers.' new', 'color' => 'purple'],
            ['label' => 'Active Subs', 'value' => $totalSubscriptions, 'sub' => 'Total Subscription', 'color' => 'emerald'],
        ];
    @endphp

    @foreach($stats as $stat)
    <div class="relative group glass p-8 rounded-[2rem] overflow-hidden hover:-translate-y-2 transition-all duration-500">
        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-{{$stat['color']}}-600/10 blur-[50px] group-hover:bg-{{$stat['color']}}-600/30 transition-all"></div>
        <p class="text-zinc-500 text-[10px] font-black uppercase tracking-[0.2em] mb-4">{{ $stat['label'] }}</p>
        <h2 class="text-5xl font-black tracking-tighter">{{ number_format($stat['value']) }}</h2>
        <p class="mt-4 text-{{$stat['color']}}-500 text-[10px] font-bold uppercase tracking-widest">{{ $stat['sub'] }}</p>
    </div>
    @endforeach

    
    <div class="relative border border-yellow-500/20 bg-yellow-500/5 p-8 rounded-[2rem] overflow-hidden hover:-translate-y-2 transition-all duration-500">
        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-yellow-500/20 blur-[50px]"></div>
        <p class="text-yellow-500/50 text-[10px] font-black uppercase tracking-[0.2em] mb-4">Total Revenue</p>
        <h2 class="text-5xl font-black tracking-tighter text-yellow-500">₹{{ number_format($totalRevenue) }}</h2>
        
    </div>
</div>


<div class="grid lg:grid-cols-3 gap-8 mb-12">
    <div class="lg:col-span-2 glass p-10 rounded-[2.5rem]">
        <h3 class="text-xl font-black tracking-tight mb-10 flex items-center">
            <span class="w-2 h-2 bg-yellow-500 rounded-full mr-3"></span> Revenue Stream
        </h3>
        <div class="h-[350px]">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <div class="glass p-10 rounded-[2.5rem]">
        <h3 class="text-xl font-black tracking-tight mb-8 flex items-center">
            <span class="w-2 h-2 bg-purple-500 rounded-full mr-3"></span> User Growth
        </h3>
        <div class="h-[350px]">
            <canvas id="userChart"></canvas>
        </div>
    </div>
</div>


<div class="grid lg:grid-cols-2 gap-8">
    <!-- Plan Analytics -->
    <div class="glass p-10 rounded-[2.5rem]">
        <h3 class="text-xl font-black tracking-tight mb-8 italic text-zinc-400">/ Plan Performance</h3>
        <div class="space-y-6">
            @foreach($planAnalytics as $plan)
            <div class="group">
                <div class="flex justify-between mb-2">
                    <span class="font-bold text-zinc-300 group-hover:text-white transition">{{ $plan->name }}</span>
                    <span class="font-black text-yellow-500">₹{{ number_format($plan->revenue) }}</span>
                </div>
                <div class="w-full h-2 bg-white/5 rounded-full overflow-hidden border border-white/5">
                    <div class="h-full bg-yellow-500 group-hover:bg-yellow-400 transition-all shadow-[0_0_10px_rgba(234,179,8,0.5)]" style="width: 70%"></div>
                </div>
                <p class="text-[10px] text-zinc-600 mt-2 uppercase font-bold">{{ $plan->total_users }} Active Members</p>
            </div>
            @endforeach
        </div>
    </div> 
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { grid: { color: 'rgba(255,255,255,0.03)' }, border: { display: false }, ticks: { color: '#52525b', font: { weight: 'bold' } } },
            x: { grid: { display: false }, border: { display: false }, ticks: { color: '#52525b', font: { weight: 'bold' } } }
        }
    };

    // Revenue Chart
    const revCtx = document.getElementById('revenueChart').getContext('2d');
    const revGradient = revCtx.createLinearGradient(0, 0, 0, 400);
    revGradient.addColorStop(0, 'rgba(234, 179, 8, 0.2)');
    revGradient.addColorStop(1, 'rgba(234, 179, 8, 0)');

    new Chart(revCtx, {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun'],
            datasets: [{
                data: @json($revenueData),
                borderColor: '#eab308',
                borderWidth: 4,
                tension: 0.4,
                fill: true,
                backgroundColor: revGradient,
                pointRadius: 0
            }]
        },
        options: chartOptions
    });

    // User Chart
    new Chart(document.getElementById('userChart'), {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun'],
            datasets: [{
                data: @json($userGrowth),
                backgroundColor: '#8b5cf6',
                borderRadius: 12,
                barPercentage: 0.5
            }]
        },
        options: chartOptions
    });
</script>

@endsection