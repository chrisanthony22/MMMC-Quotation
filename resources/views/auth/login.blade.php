<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · Drydock PM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
            colors: { hull: { 900: '#0f2a3d', 800: '#16384f', 700: '#1d4a67', 100: '#e6eef3', 50: '#f3f7f9' } }
        } } }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-hull-50 text-slate-800 font-sans antialiased min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-sm">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-hull-900 tracking-tight">Drydock PM</h1>
            <p class="text-sm text-slate-500 mt-1">Sign in to your account</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="bg-white rounded-lg border border-slate-200 p-6 space-y-4 shadow-sm">
            @csrf

            @if ($errors->any())
                <div class="rounded-md bg-red-50 border border-red-200 text-red-900 text-xs px-3 py-2">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full h-10 rounded-md border border-slate-300 px-3 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full h-10 rounded-md border border-slate-300 px-3 text-sm">
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-hull-800">
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" class="w-full h-10 rounded-md bg-hull-800 text-white text-sm font-medium hover:bg-hull-700">
                Sign in
            </button>
        </form>
    </div>
</body>
</html>