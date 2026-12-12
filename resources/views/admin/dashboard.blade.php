@extends('layouts.admin')
@section('title', 'Ringkasan')

@section('content')
<div class="bar">
    <div>
        <h1>Ringkasan</h1>
        <p class="sub" style="margin:0">{{ now()->translatedFormat('l, j F Y') }}</p>
    </div>
    <a class="btn dark" href="{{ route('admin.orders.create') }}">Pesanan baru</a>
</div>

<div class="stats">
    <div class="stat gold"><span>Pendapatan bulan ini (lunas)</span><b>{{ rupiah($monthRevenue) }}</b></div>
    <div class="stat"><span>Menunggu dijemput</span><b>{{ $waiting }}</b></div>
    <div class="stat"><span>Sedang diproses</span><b>{{ $inProcess }}</b></div>
    <div class="stat"><span>Siap diambil / diantar</span><b>{{ $ready }}</b></div>
    <div class="stat"><span>Pesanan masuk hari ini</span><b>{{ $todayCount }}</b></div>
    <div class="stat"><span>Tagihan belum dibayar</span><b>{{ rupiah($unpaid) }}</b></div>
</div>

<h2 style="font-size:1.7rem;margin-bottom:1rem">Pesanan terbaru</h2>
@include('admin.orders._table', ['orders' => $latest])
@endsection
