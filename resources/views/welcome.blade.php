<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AuraPlay - Stream Unlimited</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-black text-white scroll-smooth">

<!-- 🔝 NAVBAR -->
<nav class="fixed top-0 w-full z-50 px-6 md:px-16 py-4 flex justify-between items-center bg-black/60 backdrop-blur-md">
    <h1 class="text-2xl font-black text-red-600">AuraPlay</h1>

    <a href="/login" 
       class="bg-red-600 hover:bg-red-700 px-5 py-2 rounded font-semibold transition duration-300 hover:scale-105 shadow-lg shadow-red-600/30">
        Sign In
    </a>
</nav>

<!-- 🎬 HERO -->
<div class="relative min-h-screen flex items-center justify-center text-center px-6 overflow-hidden">
    
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1626814026160-2237a95fc5a0?auto=format&fit=crop&w=1920&q=80"
             class="w-full h-full object-cover opacity-30 blur-sm">
        <div class="absolute inset-0 bg-black/70"></div>
    </div>

    <div class="relative z-10 max-w-3xl">

        <h1 class="text-4xl md:text-6xl font-extrabold leading-tight animate-fade-in">
            Unlimited movies,<br> TV shows and more.
        </h1>

        <p class="text-xl md:text-2xl mt-6 animate-fade-in">
            Watch anywhere. Cancel anytime.
        </p>

        <p class="mt-6 text-gray-300">
            Ready to watch? Enter your email to create your account.
        </p>

        <form action="/register" method="GET" class="mt-6 flex flex-col sm:flex-row gap-3 justify-center">
            <input type="email" name="email"
                   class="p-4 w-full sm:w-80 text-black rounded"
                   placeholder="Email address" required>

            <button class="bg-red-600 hover:bg-red-700 px-6 py-4 rounded font-bold transition duration-300 transform hover:scale-105 shadow-lg shadow-red-600/30">
                Get Started →
            </button>
        </form>

    </div>
</div>

<!-- 🎥 FEATURE -->
<section class="py-20 px-6 md:px-16 border-t border-zinc-800">
    <div class="grid md:grid-cols-2 gap-12 items-center max-w-6xl mx-auto">

        <div>
            <h2 class="text-4xl font-bold mb-4">Enjoy on your TV</h2>
            <p class="text-gray-400 text-lg">
                Watch on Smart TVs, Playstation, Xbox, Chromecast and more.
            </p>
        </div>

        <img src="https://assets.nflxext.com/ffe/siteui/acquisition/ourStory/fuji/desktop/tv.png">
    </div>
</section>

<!-- 📱 EXTRA SECTION -->
<section class="py-20 px-6 md:px-16 border-t border-zinc-800">
    <div class="grid md:grid-cols-2 gap-12 items-center max-w-6xl mx-auto">
        
        <img src="https://assets.nflxext.com/ffe/siteui/acquisition/ourStory/fuji/desktop/mobile.jpg">

        <div>
            <h2 class="text-4xl font-bold mb-4">Download your shows to watch offline</h2>
            <p class="text-gray-400 text-lg">
                Save your favorites easily and always have something to watch.
            </p>
        </div>

    </div>
</section>

<!-- 💳 PRICING -->
<section class="py-20 px-6 md:px-16 bg-zinc-900/40">
    
    <h2 class="text-3xl text-center font-bold mb-10">Choose Your Plan</h2>

    <div class="grid md:grid-cols-3 gap-6 max-w-5xl mx-auto">

        <!-- BASIC -->
        <div class="bg-zinc-900 p-6 rounded border hover:scale-105 transition duration-300 cursor-pointer hover:border-red-500">
            <h3 class="text-xl font-bold">Basic</h3>
            <p class="text-3xl mt-3">₹199</p>
            <p class="text-gray-400 mt-2">720p • 1 Screen</p>

            <button class="mt-4 w-full bg-red-600 py-2 rounded hover:bg-red-700">
                Choose Plan
            </button>
        </div>

        <!-- PREMIUM -->
        <div class="bg-zinc-900 p-6 rounded border-2 border-red-600 scale-105 shadow-lg shadow-red-600/20">
            <h3 class="text-xl font-bold">Premium</h3>
            <p class="text-3xl mt-3">₹699</p>
            <p class="text-gray-400 mt-2">4K • 4 Screens</p>

            <button class="mt-4 w-full bg-red-600 py-2 rounded hover:bg-red-700">
                Choose Plan
            </button>
        </div>

        <!-- STANDARD -->
        <div class="bg-zinc-900 p-6 rounded border hover:scale-105 transition duration-300 cursor-pointer hover:border-red-500">
            <h3 class="text-xl font-bold">Standard</h3>
            <p class="text-3xl mt-3">₹399</p>
            <p class="text-gray-400 mt-2">1080p • 2 Screens</p>

            <button class="mt-4 w-full bg-red-600 py-2 rounded hover:bg-red-700">
                Choose Plan
            </button>
        </div>

    </div>
</section>

<!-- ❓ FAQ -->
<section class="py-20 px-6 md:px-16">
    
    <h2 class="text-3xl text-center font-bold mb-10">Frequently Asked Questions</h2>

    <div class="max-w-3xl mx-auto space-y-4">

        <div class="bg-zinc-900 p-4 rounded cursor-pointer" onclick="toggleFAQ(this)">
            <div class="flex justify-between">
                <span>What is AuraPlay?</span>
                <span>+</span>
            </div>
            <p class="hidden text-gray-400 mt-2">
                AuraPlay is a streaming platform offering movies and web series.
            </p>
        </div>

        <div class="bg-zinc-900 p-4 rounded cursor-pointer" onclick="toggleFAQ(this)">
            <div class="flex justify-between">
                <span>How much does it cost?</span>
                <span>+</span>
            </div>
            <p class="hidden text-gray-400 mt-2">
                Plans start from ₹199 and go up to ₹699 depending on features.
            </p>
        </div>

        <div class="bg-zinc-900 p-4 rounded cursor-pointer" onclick="toggleFAQ(this)">
            <div class="flex justify-between">
                <span>Where can I watch?</span>
                <span>+</span>
            </div>
            <p class="hidden text-gray-400 mt-2">
                You can watch on mobile, desktop, TV, and tablets.
            </p>
        </div>

    </div>
</section>

<!-- 🔻 FOOTER -->
<footer class="py-10 text-center text-gray-500 border-t border-zinc-800">
    © 2026 AuraPlay. All rights reserved.
</footer>

<!-- SCRIPT -->
<script>
function toggleFAQ(element){
    const p = element.querySelector("p");
    p.classList.toggle("hidden");
}
</script>

<!-- ANIMATION -->
<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fade-in 1s ease-out;
}
</style>

</body>
</html>