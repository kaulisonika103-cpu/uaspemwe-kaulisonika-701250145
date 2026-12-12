@extends('layouts.admin')
@section('title', 'Pesanan')

@section('content')
<div class="bar">
    <h1>Pesanan</h1>
    <a class="btn dark" href="{{ route('admin.orders.create') }}">Pesanan baru</a>
</div>

<form class="filters" method="get" style="margin-bottom:1.2rem">
    <input name="q" value="{{ request('q') }}" placeholder="Cari kode, nama, atau nomor">
    <select name="status" onchange="this.form.submit()">
        <option value="">Semua status</option>
        @foreach (\App\Models\Order::STATUSES as $k => $v)
            <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
        @endforeach
    </select>
    <button class="btn line sm" type="submit">Cari</button>
</form>

@include('admin.orders._table', ['orders' => $orders])
{{ $orders->links() }}
@endsection
