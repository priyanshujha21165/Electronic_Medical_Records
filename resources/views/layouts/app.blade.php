<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'MedicalHmr')</title>

    {{-- Alpine for menu --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Vite assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    {{-- 🔷 Fixed Top Navbar --}}
    <nav class="fixed top-0 left-0 right-0 z-[600] w-full bg-blue-600 text-white shadow-md">
        <div
          x-data="{ open:false }"
          class="max-w-7xl mx-auto h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between"
        >
            {{-- Brand + Hospital badge --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('reception.dashboard') }}" class="font-extrabold text-lg leading-none">
                    MedicalHmr
                </a>
                @auth
                  <span class="hidden sm:inline text-xs bg-blue-500/40 px-2 py-0.5 rounded">
                    {{ optional(Auth::user()->client)->name ?? '—' }}
                  </span>
                @endauth
            </div>

            {{-- Kebab menu (⋮) --}}
          
            <div class="relative z-[700]">

                <button
                  @click="open=!open"
                  @click.outside="open=false"
                  class="inline-flex items-center justify-center w-10 h-10 rounded hover:bg-blue-500/30 focus:outline-none focus:ring-2 focus:ring-white/60"
                  aria-label="Open menu"
                >
                    {{-- vertical 3 dots --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="5" r="1.8"></circle>
                        <circle cx="12" cy="12" r="1.8"></circle>
                        <circle cx="12" cy="19" r="1.8"></circle>
                    </svg>
                </button>

                {{-- Dropdown panel --}}
                <div
                 <div x-show="open" x-transition.origin.top.right
     class="fixed right-4 top-16 w-56 bg-white text-gray-800 rounded-lg shadow-lg ring-1 ring-black/5 z-[900]">

                
                    <div class="py-1 text-sm">

                        {{-- Receptionist menu --}}
                        @role('Receptionist')
                          <a href="{{ route('reception.dashboard') }}" class="block px-3 py-2 hover:bg-gray-50">Dashboard</a>
                          <a href="{{ route('reception.patients.index') }}" class="block px-3 py-2 hover:bg-gray-50">Patients</a>
                          <a href="{{ route('reception.appointments.index') }}" class="block px-3 py-2 hover:bg-gray-50">Appointments</a>
                          <a href="{{ route('reception.bills.index') }}" class="block px-3 py-2 hover:bg-gray-50">Bills</a>
                          <a href="{{ route('reception.bills.create') }}" class="block px-3 py-2 hover:bg-gray-50">Generate Bill</a>
                          <a href="{{ route('reception.lab-bills.index') }}" class="block px-3 py-2 hover:bg-gray-50">Lab Bills</a>           
                          <div class="my-1 border-t"></div>
                        @endrole

                        {{-- Admin / Super Admin shortcuts --}}
                        @role('Admin')
                          <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 hover:bg-gray-50">Admin</a>
                        @endrole
                        @role('Super Admin')
                          <a href="{{ route('superadmin.dashboard') }}" class="block px-3 py-2 hover:bg-gray-50">Super Admin</a>
                        @endrole
                        @if(auth()->check() && (auth()->user()->hasRole('Admin') || auth()->user()->hasRole('Super Admin')))
                          <div class="my-1 border-t"></div>
                        @endif

                        {{-- Profile / Logout --}}
                        @auth
                          <a href="{{ route('profile.edit') }}" class="block px-3 py-2 hover:bg-gray-50">Profile</a>
                          <form method="POST" action="{{ route('logout') }}">
                              @csrf
                              <button type="submit" class="w-full text-left px-3 py-2 hover:bg-gray-50">Logout</button>
                          </form>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>

    {{-- Main content (clear the fixed bar) --}}
    <main class="pt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @yield('content')
        </div>
    </main>
</body>
</html>
