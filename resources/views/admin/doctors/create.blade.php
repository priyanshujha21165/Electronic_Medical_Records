
@extends('layouts.admin')

@section('title','Add Doctor')

@section('content')
<div class="max-w-4xl mx-auto">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">Add Doctor</h1>
    <a href="{{ route('admin.doctors.index') }}"
       class="px-3 py-2 rounded bg-gray-200 hover:bg-gray-300 text-sm">← Back</a>
  </div>

  <div class="bg-white rounded-lg shadow p-6">
    <form method="POST" action="{{ route('admin.doctors.store') }}">
      @csrf

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium mb-1">Full Name</label>
          <input name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2" required>
          @error('name')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Specialty</label>
          <input name="specialty" value="{{ old('specialty') }}" class="w-full border rounded px-3 py-2" required>
          @error('specialty')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Email</label>
          <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2">
          @error('email')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Phone</label>
          <input name="phone" value="{{ old('phone') }}" class="w-full border rounded px-3 py-2">
          @error('phone')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Status</label>
          <select name="status" class="w-full border rounded px-3 py-2">
            <option value="active" {{ old('status')==='active'?'selected':'' }}>Active</option>
            <option value="inactive" {{ old('status')==='inactive'?'selected':'' }}>Inactive</option>
          </select>
          @error('status')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Multi-tenant binding --}}
        <input type="hidden" name="client_id" value="{{ auth()->user()->client_id }}">
      </div>

      <div class="mt-6">
        <button class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Save Doctor</button>
      </div>
    </form>
  </div>
</div>
@endsection
