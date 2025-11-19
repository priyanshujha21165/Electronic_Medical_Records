@extends('layouts.superadminlte')

@section('title','Superadmin Dashboard')

@push('styles')
<!-- DataTables (optional) -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">
@endpush

@section('content')
<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0">Superadmin Dashboard <small class="text-muted">Subscription & Access Management</small></h1>
  </div>
</div>

<section class="content">
<div class="container-fluid">

  {{-- KPI Cards --}}
  <div class="row">
    <div class="col-md-3">
      <div class="small-box bg-primary">
        <div class="inner">
          <h3>{{ $activeClients }}</h3>
          <p>Total Active Clients</p>
        </div>
        <a href="{{ route('superadmin.clients.index') }}" class="small-box-footer">View All Accounts <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="small-box bg-danger">
        <div class="inner">
          <h3>{{ $pendingApprovals }}</h3>
          <p>Pending Approvals</p>
        </div>
        <a href="#queue" class="small-box-footer">Action Required <i class="fas fa-exclamation-circle"></i></a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="small-box bg-warning">
        <div class="inner">
          <h3>{{ $upcomingRenewals }}</h3>
          <p>Upcoming Renewals (30d)</p>
        </div>
        <a href="#queue" class="small-box-footer">Review & Approve <i class="fas fa-arrow-right"></i></a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="small-box bg-success">
        <div class="inner">
          <h3>{{ $deactivationRequests }}</h3>
          <p>Deactivation Requests</p>
        </div>
        <a href="#queue" class="small-box-footer">Review Requests <i class="fas fa-arrow-right"></i></a>
      </div>
    </div>
  </div>

  {{-- Renewal Chart --}}
  <div class="row mb-3">
    <div class="col-md-12">
      <div class="card card-dark">
        <div class="card-header"><h3 class="card-title">Renewals Forecast (by month)</h3></div>
        <div class="card-body">
          <canvas id="renewalChart" height="80"></canvas>
        </div>
      </div>
    </div>
  </div>

  {{-- Action Queue --}}
  <a id="queue"></a>
  <div class="card card-outline card-primary">
    <div class="card-header"><h3 class="card-title">Action Queue: Pending Approvals & Urgent Tasks</h3></div>
    <div class="card-body table-responsive p-0">
      <table class="table table-hover mb-0" id="queueTable">
        <thead>
          <tr>
            <th>Client</th><th>Plan</th><th>Status</th><th>Renewal Date</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($queue as $sub)
            <tr>
              <td>{{ $sub->client->client_code }} — {{ $sub->client->name }}</td>
              <td>{{ $sub->plan->name }}</td>
              <td>
                @php $badge = [
                  'PENDING_APPROVAL'=>'badge-danger',
                  'RENEWAL_DUE'=>'badge-warning',
                  'DEACTIVATION_REQUESTED'=>'badge-info'
                ][$sub->status] ?? 'badge-secondary'; @endphp
                <span class="badge {{ $badge }}">{{ str_replace('_',' ', $sub->status) }}</span>
              </td>
              <td>{{ \Carbon\Carbon::parse($sub->renewal_date)->toFormattedDateString() }}</td>
              <td class="d-flex gap-1">
                @if($sub->status === 'PENDING_APPROVAL')
                  <form method="POST" action="{{ route('superadmin.subscriptions.approve',$sub) }}" class="mr-1">
                    @csrf <button class="btn btn-sm btn-success">Approve</button>
                  </form>
                @endif
                @if(in_array($sub->status,['RENEWAL_DUE','ACTIVE']))
                  <form method="POST" action="{{ route('superadmin.subscriptions.renew',$sub) }}" class="form-inline">
                    @csrf
                    <input type="date" name="renewal_date" class="form-control form-control-sm mr-1" required>
                    <button class="btn btn-sm btn-primary">Renew</button>
                  </form>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  {{-- Client & Subscription Master List --}}
  <div class="card card-outline card-dark">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title">Client & Subscription Master List</h3>
      <a href="{{ route('superadmin.clients.create') }}" class="btn btn-sm btn-primary">
        <i class="fas fa-plus-circle"></i> New Client
      </a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped" id="clientsTable">
          <thead>
            <tr>
              <th>Client ID</th><th>Name</th><th>Type</th><th>Plan</th><th>Renewal</th><th>Status</th><th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($clients as $c)
              <tr>
                <td>{{ $c->client_code }}</td>
                <td>{{ $c->name }}</td>
                <td>{{ $c->vertical }}</td>
                <td>{{ optional($c->subscription->plan)->name }}</td>
                <td>{{ optional($c->subscription)->renewal_date ? \Carbon\Carbon::parse($c->subscription->renewal_date)->toDateString() : '-' }}</td>
                <td>
                  <span class="badge badge-{{ $c->status==='ACTIVE' ? 'success' : ($c->status==='PENDING' ? 'warning' : 'secondary') }}">{{ $c->status }}</span>
                </td>
                <td>
                  <a class="btn btn-xs btn-outline-secondary" href="{{ route('superadmin.clients.edit',$c) }}">Edit</a>
                  @if($c->status!=='DEACTIVATED')
                    <form action="{{ route('superadmin.clients.deactivate',$c) }}" method="POST" class="d-inline">@csrf
                      <button class="btn btn-xs btn-outline-danger">Deactivate</button>
                    </form>
                  @else
                    <form action="{{ route('superadmin.clients.reactivate',$c) }}" method="POST" class="d-inline">@csrf
                      <button class="btn btn-xs btn-outline-success">Reactivate</button>
                    </form>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="mt-2">
        {{ $clients->links() }}
      </div>
    </div>
  </div>

  {{-- Recent Activity --}}
  <div class="card card-outline card-secondary">
    <div class="card-header"><h3 class="card-title">Recent Activity & Audit Log</h3></div>
    <div class="card-body p-0">
      <table class="table table-sm mb-0">
        <thead><tr><th>Timestamp</th><th>Client</th><th>Action</th><th>Performed By</th><th>Details</th></tr></thead>
        <tbody>
          @foreach($activities as $a)
            <tr>
              <td>{{ $a->created_at->format('Y-m-d H:i') }}</td>
              <td>{{ optional($a->client)->client_code }} {{ optional($a->client)->name }}</td>
              <td>{{ $a->action }}</td>
              <td>{{ optional($a->user)->name ?? 'System' }}</td>
              <td><code style="white-space: pre-wrap">{{ $a->meta ? json_encode($a->meta) : '-' }}</code></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

</div>
</section>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>
<script>
  $(function(){
    $('#clientsTable').DataTable({ paging:false, info:false });
    $('#queueTable').DataTable({ paging:false, searching:false, info:false });

    const labels = @json($chartData->pluck('m'));
    const data = @json($chartData->pluck('c'));
    const ctx = document.getElementById('renewalChart');
    new Chart(ctx, {
      type: 'bar',
      data: { labels, datasets: [{ label:'Renewals', data }] },
      options: { responsive:true, plugins:{ legend:{ display:false } } }
    });
  });
</script>
@endpush
