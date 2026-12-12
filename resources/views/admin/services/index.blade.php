@extends('layouts.admin')
@section('title', 'Layanan')

@section('content')
<div class="bar">
    <div>
        <h1>Layanan dan harga</h1>
        <p class="sub" style="margin:0">Perubahan harga hanya berlaku untuk pesanan baru.</p>
    </div>
    <a class="btn dark" href="{{ route('admin.services.create') }}">Tambah layanan</a>
</div>

<div class="tablebox">
    <table>
        <thead><tr><th>Layanan</th><th>Harga</th><th>Durasi</th><th>Pesanan</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach ($services as $s)
            <tr>
                <td><strong>{{ $s->name }}</strong><br><small style="color:var(--slate)">{{ $s->description }}</small></td>
                <td>{{ rupiah($s->price) }} / {{ $s->unit }}</td>
                <td>{{ $s->duration }}</td>
                <td>{{ $s->orders_count }}</td>
                <td><span class="badge {{ $s->is_active ? 'ok' : '' }}">{{ $s->is_active ? 'Tampil' : 'Disembunyikan' }}</span></td>
                <td>
                    <div class="actions">
                        <a class="btn line sm" href="{{ route('admin.services.edit', $s) }}">Ubah</a>
                        <form method="post" action="{{ route('admin.services.destroy', $s) }}" onsubmit="return confirm('Hapus layanan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn danger sm" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
