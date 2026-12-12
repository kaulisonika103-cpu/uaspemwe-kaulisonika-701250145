@extends('layouts.admin')
@section('title', $order->code)

@section('content')
<div class="bar noprint">
    <div>
        <h1>{{ $order->code }}</h1>
        <p class="sub" style="margin:0">Dibuat {{ $order->created_at->translatedFormat('j F Y, H:i') }}
            {{ $order->source === 'online' ? '(pesanan online)' : '' }}</p>
    </div>
    <div style="display:flex;gap:.6rem">
        <a class="btn line" href="https://wa.me/{{ $order->whatsapp }}" target="_blank" rel="noopener">Hubungi pelanggan</a>
        <button class="btn dark" onclick="window.print()">Cetak nota</button>
    </div>
</div>

<div class="two">
    <div class="nota">
        <header>
            <div>
                <h2>{{ config('app.name') }}</h2>
                <small>{{ config('app.business.address') }}</small>
            </div>
            <div style="text-align:right"><strong>{{ $order->code }}</strong><br><small>{{ $order->created_at->format('d/m/Y H:i') }}</small></div>
        </header>
        <div class="row"><span>Pelanggan</span><span>{{ $order->customer_name }}</span></div>
        <div class="row"><span>Telepon</span><span>{{ $order->phone }}</span></div>
        @if ($order->address)<div class="row"><span>Alamat</span><span style="max-width:60%;text-align:right">{{ $order->address }}</span></div>@endif
        <hr style="border:0;border-top:1px solid var(--mist);margin:.8rem 0">
        <div class="row"><span>{{ $order->service->name }}</span><span>{{ rtrim(rtrim($order->qty, '0'), '.') }} {{ $order->service->unit }} x {{ rupiah($order->unit_price) }}</span></div>
        @if ($order->notes)<div class="row"><span>Catatan</span><span style="max-width:60%;text-align:right">{{ $order->notes }}</span></div>@endif
        <div class="row grand"><span>Total</span><span>{{ rupiah($order->total) }}</span></div>
        <div class="row"><span>Pembayaran</span><span>{{ $order->paid ? 'Lunas' : 'Belum dibayar' }}</span></div>
        <div class="row"><span>Status</span><span>{{ $order->status_label }}</span></div>
        <p style="margin-top:1.4rem;font-size:.85rem;color:var(--slate)">Lacak pesanan di {{ url('/lacak') }} dengan kode di atas. Terima kasih telah mempercayakan pakaian Anda kepada kami.</p>
    </div>

    <div class="noprint">
        <form class="card" method="post" action="{{ route('admin.orders.update', $order) }}">
            @csrf @method('PATCH')
            <div class="field">
                <label for="status">Status pengerjaan</label>
                <select id="status" name="status">
                    @foreach (\App\Models\Order::STATUSES as $k => $v)
                        <option value="{{ $k }}" @selected($order->status === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="qty">Berat / jumlah ({{ $order->service->unit }})</label>
                <input id="qty" name="qty" type="number" step="0.5" min="0.5" value="{{ rtrim(rtrim($order->qty, '0'), '.') }}" required>
            </div>
            <label class="check"><input type="checkbox" name="paid" value="1" @checked($order->paid)> Sudah dibayar</label>
            <button class="btn dark" type="submit">Simpan perubahan</button>
        </form>

        <form method="post" action="{{ route('admin.orders.destroy', $order) }}" style="margin-top:1rem" onsubmit="return confirm('Hapus pesanan ini?')">
            @csrf @method('DELETE')
            <button class="btn danger sm" type="submit">Hapus pesanan</button>
        </form>
    </div>
</div>
@endsection
