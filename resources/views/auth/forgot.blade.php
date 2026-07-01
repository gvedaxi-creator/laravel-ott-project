<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password - AuraPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-black text-white flex items-center justify-center min-h-screen">

<div class="relative w-full max-w-md bg-black/70 backdrop-blur-xl p-8 rounded-2xl border border-white/10 shadow-xl">

    <h2 class="text-3xl font-bold mb-6">Reset Password</h2>

    {{-- ERROR --}}
    @if(session('fail'))
        <div class="bg-red-500/20 border border-red-500 text-red-300 p-3 rounded mb-4">
            {{ session('fail') }}
        </div>
    @endif

    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="bg-green-500/20 border border-green-500 text-green-300 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="/reset-password-basic" class="space-y-4">
        @csrf

        <!-- EMAIL -->
        <input type="email" name="email" placeholder="Enter your email"
               class="w-full p-3 rounded text-black" required>

        <!-- PASSWORD -->
        <input type="password" name="password" placeholder="New Password"
               class="w-full p-3 rounded text-black" required>

        <!-- CONFIRM PASSWORD -->
        <input type="password" name="password_confirmation" placeholder="Confirm Password"
               class="w-full p-3 rounded text-black" required>

        <!-- BUTTON -->
        <button class="w-full bg-red-600 hover:bg-red-700 py-3 rounded font-bold">
            Reset Password
        </button>
    </form>

    <p class="text-sm text-gray-400 mt-4 text-center">
        Remember your password?
        <a href="/login" class="text-white underline">Login</a>
    </p>

</div>

</body>
</html>