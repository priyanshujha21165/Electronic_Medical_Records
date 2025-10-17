<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MedicalHmr')</title>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Load compiled CSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    {{-- 🌐 Navbar --}}
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-lg font-bold">MedicalHmr</h1>

            <div class="space-x-4 flex items-center">
                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>

                {{-- Receptionist Menu --}}
                @role('Receptionist')
                     <a href="{{ route('reception.patients.index') }}" class="hover:underline">Patients</a>
                    <a href="{{ route('reception.appointments.index') }}" class="hover:underline">Appointments</a>
                     <a href="{{ route('reception.bills.index') }}" class="hover:underline">Bills</a>   {{-- ✅ list --}}
                    <a href="{{ route('reception.bills.create') }}" class="hover:underline">Generate Bill</a> {{-- ✅ create --}}
                @endrole

                {{-- Common Menu --}}
                @auth
                    <a href="{{ route('profile.edit') }}" class="hover:underline">Profile</a>

                    {{-- Logout Form --}}
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:underline">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="container mx-auto p-6">
        @yield('content')
    </main>
</body>
</html>
