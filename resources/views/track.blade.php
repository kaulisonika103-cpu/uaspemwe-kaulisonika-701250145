@extends('layouts.public')
@section('title', 'Lacak pesanan - '.config('app.name'))

@section('body')
<header class="top">
    <div class="wrap">
        <a class="brand" href="{{ route('home') }}">{{ config('app.name') }}</a>
        <nav><a href="{{ route('home') }}">Beranda</a></nav>
    </div>
</header>

<main class="track-page">
    <div class="wrap">
        <div class="track-card">
            <h1>Lacak pesanan</h1>
            <form method="get" action="{{ route('track') }}" style="display:flex;gap:.6rem;margin-top:1.2rem;flex-wrap:wrap">
                <input name="kode" value="{{ $kode }}" placeholder="ML-000000-XXXX" required
                       style="flex:1;min-width:200px;padding:.75rem .9rem;border:1px solid #C9D0DB;border-radius:4px;font:500 1rem 'Jost',sans-serif;letter-spacing:.08em;text-transform:uppercase">
                <button class="btn dark" type="submit">Cari</button>
            </form>

            @if ($baru && $order)
                <div class="flash ok" style="margin-top:1.4rem">Pesanan diterima. Simpan kode <strong>{{ $order->code }}</strong> untuk memantau pesanan Anda. Kami akan menghubungi Anda lewat WhatsApp.</div>
            @endif

            @if ($kode !== '' && ! $order)
                <div class="flash err" style="margin-top:1.4rem">Kode <strong>{{ $kode }}</strong> tidak ditemukan. Periksa kembali penulisan kode pada nota Anda.</div>
            @endif

            @if ($order)
                @php
                    $keys = array_keys(\App\Models\Order::STATUSES);
                    $idx = array_search($order->status, $keys);
                @endphp
                <ol class="timeline">
                    @foreach (\App\Models\Order::STATUSES as $key => $label)
                        <li class="{{ $loop->index <= $idx ? 'done' : '' }} {{ $loop->index === $idx ? 'now' : '' }}">{{ $label }}</li>
                    @endforeach
                </ol>
                <dl class="meta">
                    <div><dt>Kode nota</dt><dd>{{ $order->code }}</dd></div>
                    <div><dt>Layanan</dt><dd>{{ $order->service->name }}</dd></div>
                    <div><dt>Jumlah</dt><dd>{{ rtrim(rtrim($order->qty, '0'), '.') }} {{ $order->service->unit }}</dd></div>
                    <div><dt>Total</dt><dd>{{ rupiah($order->total) }} <span class="badge {{ $order->paid ? 'ok' : 'gold' }}">{{ $order->paid ? 'Lunas' : 'Belum dibayar' }}</span></dd></div>
                </dl>
            @endif
        </div>
    </div>
</main>
@endsection
