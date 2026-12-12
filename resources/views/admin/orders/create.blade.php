@extends('layouts.admin')
@section('title', 'Pesanan baru')

@section('content')
<h1>Pesanan baru</h1>
<p class="sub">Catat pesanan yang datang langsung ke outlet.</p>

<form class="card" method="post" action="{{ route('admin.orders.store') }}">
    @csrf
    <div class="grid2">
        <div class="field">
            <label for="customer_name">Nama pelanggan</label>
            <input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required>
            @error('customer_name')<span class="err">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="phone">Nomor WhatsApp</label>
            <input id="phone" name="phone" value="{{ old('phone') }}" required>
            @error('phone')<span class="err">{{ $message }}</span>@enderror
        </div>
    </div>
    <div class="field">
        <label for="address">Alamat (opsional)</label>
        <textarea id="address" name="address">{{ old('address') }}</textarea>
    </div>
    <div class="grid2">
        <div class="field">
            <label for="service_id">Layanan</label>
            <select id="service_id" name="service_id" required>
                <option value="">Pilih layanan</option>
                @foreach ($services as $s)
                    <option value="{{ $s->id }}" @selected(old('service_id') == $s->id)>{{ $s->name }} - {{ rupiah($s->price) }}/{{ $s->unit }}</option>
                @endforeach
            </select>
            @error('service_id')<span class="err">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="qty">Berat (kg) atau jumlah (pcs)</label>
            <input id="qty" name="qty" type="number" step="0.5" min="0.5" value="{{ old('qty') }}" required>
            @error('qty')<span class="err">{{ $message }}</span>@enderror
        </div>
    </div>
    <div class="field">
        <label for="notes">Catatan</label>
        <textarea id="notes" name="notes" style="min-height:70px">{{ old('notes') }}</textarea>
    </div>
    <label class="check"><input type="checkbox" name="paid" value="1" @checked(old('paid'))> Sudah dibayar</label>
    <div style="display:flex;gap:.6rem">
        <button class="btn dark" type="submit">Simpan pesanan</button>
        <a class="btn line" href="{{ route('admin.orders.index') }}">Batal</a>
    </div>
</form>
@endsection
