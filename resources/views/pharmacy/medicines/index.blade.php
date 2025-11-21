@extends('layouts.admin')

@section('title', 'Medicines | Pharmacy')
@section('page_header', 'Medicines')
@section('content')
<div class="p-4">
	<a class="btn btn-primary" href="{{ route('pharmacy.medicines.create') }}">Add</a>
	<table class="table w-full mt-3">
<thead><tr><th>SKU</th><th>Name</th><th>Stock</th><th>Price</th></tr></thead>
<tbody>
@foreach($medicines as $m)
<tr><td>{{ $m->sku }}</td><td>{{ $m->name }}</td><td>{{ $m->stock }}</td><td>{{ $m->sale_price }}</td></tr>
@endforeach
</tbody>
</table>
	{{ $medicines->links() }}
	</div>
@endsection

