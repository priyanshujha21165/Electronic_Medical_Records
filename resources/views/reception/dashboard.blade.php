@extends('layouts.app')

@section('title', 'Reception Dashboard')

@section('content')
{{-- Container sized for laptop screens (max-w-7xl) --}}
<div class="bg-gray-50">
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-5 mt-10">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
      <div>
        <h1 class="text-xl md:text-2xl font-semibold text-gray-800">Reception Dashboard</h1>
        <p class="text-gray-500 text-xs md:text-sm">
          Welcome, {{ Auth::user()->name }}
          — <span class="font-medium text-indigo-600">{{ optional(Auth::user()->client)->name ?? 'Hospital' }}</span>
        </p>
      </div>

      {{-- Quick add buttons (optional) --}}
      <div class="flex gap-2 mt-2 md:mt-0">
        <a href="{{ route('reception.patients.index') }}" class="px-3 py-1.5 text-xs rounded-lg bg-blue-600 text-white hover:bg-blue-700">+ New Patient</a>
        <a href="{{ route('reception.appointments.index') }}" class="px-3 py-1.5 text-xs rounded-lg bg-blue-600 text-white hover:bg-blue-700">+ New Appointment</a>
        <a href="{{ route('reception.bills.create') }}" class="px-3 py-1.5 text-xs rounded-lg bg-blue-600 text-white hover:bg-blue-700">+ New Bill</a>
      </div>
    </div>

   {{-- ===== Top Action Cards (interactive blue with proper spacing) ===== --}}

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">

  {{-- 🩺 Manage Patients — Royal Blue → Cyan --}}
  <a href="{{ route('reception.patients.index') }}"
     class="group relative overflow-hidden rounded-2xl p-6 text-white shadow-lg ring-1 ring-white/10
            transition transform hover:-translate-y-1 hover:shadow-2xl"
     style="background:
        radial-gradient(1200px 300px at -10% -20%, rgba(255,255,255,.14), transparent 60%),
        radial-gradient(700px 200px at 120% 120%, rgba(255,255,255,.10), transparent 60%),
        linear-gradient(135deg, #3b82f6 0%, #0ea5e9 100%);">
    <div class="flex items-center justify-between">
      <h2 class="text-lg font-semibold flex items-center gap-2">
        🩺 <span>Manage Patients</span>
      </h2>
      <div class="opacity-90 group-hover:scale-110 transition">
        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor">
          <path d="M11 21q-2.075 0-3.537-1.463Q6 18.075 6 16q0-2.075 1.463-3.537Q8.925 11 11 11q2.075 0 3.537 1.463Q16 13.925 16 16q0 2.075-1.463 3.537Q13.075 21 11 21ZM4 9V7h4V3h2v4h4v2H10v4H8V9Z"/>
        </svg>
      </div>
    </div>
    <div class="mt-5 grid grid-cols-2 text-sm">
      <span class="text-white/85">Today</span>
      <span class="text-right font-bold">{{ $todayPatients ?? 0 }}</span>
      <span class="text-white/85 mt-1">Total</span>
      <span class="text-right font-bold mt-1">{{ $totalPatients ?? 0 }}</span>
    </div>
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1.5 bg-white/20"></div>
  </a>

  {{-- 📅 Manage Appointments — Indigo → Violet --}}
  <a href="{{ route('reception.appointments.index') }}"
     class="group relative overflow-hidden rounded-2xl p-6 text-white shadow-lg ring-1 ring-white/10
            transition transform hover:-translate-y-1 hover:shadow-2xl"
     style="background:
        radial-gradient(1100px 260px at -10% -20%, rgba(255,255,255,.13), transparent 60%),
        radial-gradient(800px 230px at 120% 120%, rgba(255,255,255,.10), transparent 60%),
        linear-gradient(135deg, #6366f1 0%, #a855f7 100%);">
    <div class="flex items-center justify-between">
      <h2 class="text-lg font-semibold flex items-center gap-2">
        📅 <span>Manage Appointments</span>
      </h2>
      <div class="opacity-90 group-hover:scale-110 transition">
        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor">
          <path d="M7 11h5v5H7v-5Zm-4 9q-.825 0-1.412-.587Q1 18.825 1 18V6q0-.825.588-1.412Q2.175 4 3 4h2V2h2v2h8V2h2v2h2q.825 0 1.413.588Q21 5.175 21 6v12q0 .825-.587 1.413Q19.825 20 19 20Z"/>
        </svg>
      </div>
    </div>
    <div class="mt-5 grid grid-cols-2 text-sm">
      <span class="text-white/85">Today</span>
      <span class="text-right font-bold">{{ $todayAppointments ?? 0 }}</span>
      <span class="text-white/85 mt-1">Total</span>
      <span class="text-right font-bold mt-1">{{ $totalAppointments ?? 0 }}</span>
    </div>
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1.5 bg-white/20"></div>
  </a>

  {{-- 💰 Generate Bills — Emerald → Teal --}}
  <a href="{{ route('reception.bills.create') }}"
     class="group relative overflow-hidden rounded-2xl p-6 text-white shadow-lg ring-1 ring-white/10
            transition transform hover:-translate-y-1 hover:shadow-2xl"
     style="background:
        radial-gradient(1100px 260px at -10% -20%, rgba(255,255,255,.13), transparent 60%),
        radial-gradient(800px 230px at 120% 120%, rgba(255,255,255,.10), transparent 60%),
        linear-gradient(135deg, #10b981 0%, #14b8a6 100%);">
    <div class="flex items-center justify-between">
      <h2 class="text-lg font-semibold flex items-center gap-2">
        💰 <span>Generate Bills</span>
      </h2>
      <div class="opacity-90 group-hover:scale-110 transition">
        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor">
          <path d="M3 6h18v12H3V6Zm2 2v8h14V8H5Zm2 2h4v4H7v-4Z"/>
        </svg>
      </div>
    </div>
    <div class="mt-5 grid grid-cols-2 text-sm">
      <span class="text-white/85">Today’s Rev.</span>
      <span class="text-right font-bold">Rs {{ number_format($todayRevenue ?? 0, 2) }}</span>
      <span class="text-white/85 mt-1">Total Bills</span>
      <span class="text-right font-bold mt-1">{{ $totalBills ?? 0 }}</span>
    </div>
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1.5 bg-white/20"></div>
  </a>

</div>



    {{-- ===== Slim Dark KPI Ribbon (laptop-height) ===== --}}
    <div class="mt-5 bg-slate-900 text-slate-100 rounded-xl shadow border border-slate-800">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3 px-4 md:px-6 py-3 text-xs md:text-sm">
        <div class="flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
          <span class="opacity-80">Total Occupancy:</span>
          <span class="font-semibold text-amber-300">{{ $occRate ?? '85%' }}</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-sky-400"></span>
          <span class="opacity-80">Available Beds:</span>
          <span class="font-semibold">{{ $bedAvail ?? 50 }}</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-amber-400"></span>
          <span class="opacity-80">Avg ER Wait:</span>
          <span class="font-semibold">{{ $avgErWait ?? '45 mins' }}</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
          <span class="opacity-80">Revenue Today:</span>
          <span class="font-semibold">Rs {{ number_format($revToday ?? 0) }}</span>
        </div>
      </div>
    </div>

    {{-- ===== Compact Interactive Charts (laptop-friendly heights) ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6 mt-5">

      {{-- Patient Flow (line) --}}
      <div class="bg-white rounded-xl shadow border p-3">
        <div class="flex items-center justify-between mb-1">
          <h3 class="text-gray-800 font-semibold text-sm">Patient Flow (7 Days)</h3>
          <span class="text-xs text-gray-500">Trend</span>
        </div>
        <div class="relative h-40"><canvas id="chartPatientFlow"></canvas></div>
      </div>

      {{-- Admissions vs Discharges (bars) --}}
      <div class="bg-white rounded-xl shadow border p-3">
        <div class="flex items-center justify-between mb-1">
          <h3 class="text-gray-800 font-semibold text-sm">Admissions vs Discharges</h3>
          <span class="text-xs text-gray-500">{{ now()->format('M Y') }}</span>
        </div>
        <div class="relative h-40"><canvas id="chartAdmitDisc"></canvas></div>
      </div>

      {{-- Capacity (stacked) --}}
      <div class="bg-white rounded-xl shadow border p-3">
        <div class="flex items-center justify-between mb-1">
          <h3 class="text-gray-800 font-semibold text-sm">Capacity Overview</h3>
          <span class="text-xs text-gray-500">Occupied vs Free</span>
        </div>
        <div class="relative h-40"><canvas id="chartCapacity"></canvas></div>
      </div>

      {{-- Utilization (donut) --}}
      <div class="bg-white rounded-xl shadow border p-3">
        <div class="flex items-center justify-between mb-1">
          <h3 class="text-gray-800 font-semibold text-sm">Procedure Utilization</h3>
          <span class="text-xs text-gray-500">OR Block</span>
        </div>
        <div class="relative h-40"><canvas id="chartUtilization"></canvas></div>
      </div>

    </div>

  </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const BLUE = '#2563eb', BLUE_FILL='rgba(37,99,235,0.15)';
const EMERALD='#10b981', AMBER='#f59e0b', SLATE='#64748b';

function grad(ctx, color){
  const g = ctx.createLinearGradient(0,0,0,160);
  g.addColorStop(0, color); g.addColorStop(1,'rgba(0,0,0,0)');
  return g;
}

// ---- Patient Flow (line)
(() => {
  const el = document.getElementById('chartPatientFlow'); if(!el) return;
  const labels = {!! json_encode(($pfLabels ?? data_get($patientsChart ?? [], 'labels', []))) !!};
  const data   = {!! json_encode(($pfData   ?? data_get($patientsChart ?? [], 'data',   []))) !!};
  const ctx = el.getContext('2d');
  new Chart(ctx, {
    type:'line',
    data:{ labels, datasets:[{
      label:'Patients', data,
      borderColor: BLUE, backgroundColor: grad(ctx, BLUE_FILL),
      borderWidth:2, fill:true, tension:.35, pointRadius:0
    }]},
    options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}},
      scales:{ x:{grid:{display:false}}, y:{grid:{color:'#eef2f7'}, ticks:{precision:0}} } }
  });
})();

// ---- Admissions vs Discharges (grouped bars)
(() => {
  const el = document.getElementById('chartAdmitDisc'); if(!el) return;
  const labels = {!! json_encode(($adLabels ?? data_get($revenueChart ?? [], 'labels', []))) !!};
  const admits = {!! json_encode(($admissions ?? [])) !!};
  const dischs = {!! json_encode(($discharges ?? [])) !!};
  new Chart(el, {
    type:'bar',
    data:{ labels, datasets:[
      {label:'Admitted', data: admits, backgroundColor: EMERALD},
      {label:'Discharged', data: dischs, backgroundColor: AMBER}
    ]},
    options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{position:'bottom'}},
      scales:{ x:{stacked:false}, y:{beginAtZero:true, ticks:{precision:0}} } }
  });
})();

// ---- Capacity (stacked)
(() => {
  const el = document.getElementById('chartCapacity'); if(!el) return;
  const labels = {!! json_encode(($capacityLabels ?? ['ICU','ER','Med-Surg','Ward A','Ward B'])) !!};
  const occ    = {!! json_encode(($capacityOccupied ?? [18,22,35,28,30])) !!};
  const free   = {!! json_encode(($capacityFree ?? [2,8,5,12,10])) !!};
  new Chart(el, {
    type:'bar',
    data:{ labels, datasets:[
      {label:'Occupied', data: occ,  backgroundColor: BLUE},
      {label:'Free',     data: free, backgroundColor: SLATE}
    ]},
    options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{position:'bottom'}},
      scales:{ x:{stacked:true}, y:{stacked:true, beginAtZero:true, ticks:{precision:0}} } }
  });
})();

// ---- Utilization (donut with center text)
(() => {
  const el = document.getElementById('chartUtilization'); if(!el) return;
  const util = Number({!! json_encode(($procUtil ?? 72)) !!});
  new Chart(el, {
    type:'doughnut',
    data:{ labels:['Used','Available'], datasets:[
      { data:[util, 100-util], backgroundColor:[AMBER, '#e5e7eb'], borderWidth:0, cutout:'72%' }
    ]},
    options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}} },
    plugins:[{
      id:'centerText',
      afterDraw(c){
        const {ctx} = c; ctx.save();
        ctx.font='600 14px ui-sans-serif,system-ui';
        ctx.fillStyle='#111827'; ctx.textAlign='center'; ctx.textBaseline='middle';
        ctx.fillText(util + '%', c.width/2, c.height/2); ctx.restore();
      }
    }]
  });
})();
</script>
@endsection
