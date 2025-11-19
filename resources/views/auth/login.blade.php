<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | MedicalHmr</title>

    {{-- Load your Tailwind / app styles via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white shadow-lg rounded-lg px-8 py-6">
        {{-- Logo / Title --}}
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800">MedicalHmr</h1>
            <p class="mt-1 text-sm text-gray-500">Sign in to continue</p>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-4 text-sm text-red-600">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Login Form --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                    Email
                </label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       class="block w-full rounded-md border-gray-300 shadow-sm text-sm
                              focus:border-blue-500 focus:ring-blue-500">
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>
                <input id="password"
                       type="password"
                       name="password"
                       required
                       class="block w-full rounded-md border-gray-300 shadow-sm text-sm
                              focus:border-blue-500 focus:ring-blue-500">
            </div>

            {{-- Remember Me + Forgot --}}
            <div class="mb-4 flex items-center justify-between">
                <label class="flex items-center text-sm text-gray-700">
                    <input type="checkbox"
                           name="remember"
                           class="rounded border-gray-300 text-blue-600 shadow-sm
                                  focus:border-blue-500 focus:ring-blue-500">
                    <span class="ml-2">Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-blue-600 hover:text-blue-800"
                       href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>

            {{-- Submit --}}
            <div class="mt-6">
                <button type="submit"
                        class="w-full inline-flex justify-center items-center px-4 py-2
                               bg-blue-600 border border-transparent rounded-md
                               font-semibold text-sm text-white tracking-wide
                               hover:bg-blue-700 focus:outline-none focus:ring-2
                               focus:ring-offset-2 focus:ring-blue-500">
                    Log in
                </button>
            </div>
        </form>

        {{-- Helper accounts (optional hint) --}}
        <div class="mt-6 text-xs text-gray-500">
            <p>Example logins (from seeders):</p>
            <p>Super Admin: <code>superadmin@example.com / SuperAdmin@123</code></p>
            <p>Admin: <code>admin@example.com / Admin@123</code></p>
        </div>
    </div>
</div>

</body>
</html>
