@extends('layouts.receptionlte')


@section('title', 'Register New Patient')

@section('content')
<div class="flex justify-center mt-6">
    <div class="w-full max-w-xl bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold text-blue-700 mb-4 text-center">🩺 Register New Patient</h2>

        {{-- ✅ Success / Error messages --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-2 rounded mb-3 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-2 rounded mb-3 text-sm">
                <ul class="list-disc ml-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('reception.patients.store') }}" method="POST" class="space-y-3">
            @csrf

            {{-- 🧩 Removed MRN — patient_id auto-generated in controller --}}
            <p class="text-sm text-gray-500 text-center">
                🆔 Patient ID will be auto-generated (e.g., PT-0001, PT-0002...)
            </p>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="first_name" class="block text-gray-700 text-sm font-semibold">First Name</label>
                    <input type="text" name="first_name" id="first_name" required
                           class="w-full mt-1 border border-gray-300 rounded-md p-1.5 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>
                <div>
                    <label for="last_name" class="block text-gray-700 text-sm font-semibold">Last Name</label>
                    <input type="text" name="last_name" id="last_name"
                           class="w-full mt-1 border border-gray-300 rounded-md p-1.5 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="dob" class="block text-gray-700 text-sm font-semibold">Date of Birth</label>
                    <input type="date" name="dob" id="dob"
                           class="w-full mt-1 border border-gray-300 rounded-md p-1.5 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>
                <div>
                    <label for="gender" class="block text-gray-700 text-sm font-semibold">Gender</label>
                    <select name="gender" id="gender"
                            class="w-full mt-1 border border-gray-300 rounded-md p-1.5 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                        <option value="" selected disabled>Select</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="contact" class="block text-gray-700 text-sm font-semibold">Contact</label>
                    <input type="text" name="contact" id="contact"
                           class="w-full mt-1 border border-gray-300 rounded-md p-1.5 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>
                <div>
                    <label for="email" class="block text-gray-700 text-sm font-semibold">Email</label>
                    <input type="email" name="email" id="email"
                           class="w-full mt-1 border border-gray-300 rounded-md p-1.5 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="address" class="block text-gray-700 text-sm font-semibold">Address</label>
                <textarea name="address" id="address" rows="2"
                          class="w-full mt-1 border border-gray-300 rounded-md p-1.5 text-sm focus:ring-2 focus:ring-blue-400 focus:outline-none"></textarea>
            </div>

            <div class="text-center pt-2">
                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-1.5 text-sm rounded-md shadow hover:bg-blue-700 transition">
                    💾 Save Patient
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
