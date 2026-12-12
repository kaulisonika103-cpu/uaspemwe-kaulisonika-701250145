@extends('layouts.admin')
@section('title', $service->exists ? 'Ubah layanan' : 'Tambah layanan')

@section('content')
<h1>{{ $service->exists ? 'Ubah layanan' : 'Tambah layanan' }}</h1>
<p class="sub">Layanan yang ditampilkan akan muncul di website dan formulir pesanan.</p>

<form class="card" method="post" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">
    @csrf
    @if ($service->exists) @method('PUT') @endif

    <div class="field">
        <label for="name">Nama layanan</label>
        <input id="name" name="name" value="{{ old('name', $service->name) }}" required>
        @error('name')<span class="err">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="description">Deskripsi singkat</label>
        <textarea id="description" name="description" style="min-height:70px">{{ old('description', $service->description) }}</textarea>
        @error('description')<span class="err">{{ $message }}</span>@enderror
    </div>
    <div class="grid2">
        <div class="field">
            <label for="price">Harga (Rp)</label>
            <input id="price" name="price" type="number" min="0" value="{{ old('price', $service->price) }}" required>
            @error('price')<span class="err">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="unit">Satuan</label>
            <select id="unit" name="unit">
                @foreach (['kg' => 'per kg', 'pcs' => 'per pcs', 'm2' => 'per m2'] as $k => $v)
                    <option value="{{ $k }}" @selected(old('unit', $service->unit) === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="field">
        <label for="duration">Lama pengerjaan</label>
        <input id="duration" name="duration" value="{{ old('duration', $service->duration ?: '2 hari') }}" required>
    </div>
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))> Tampilkan di website</label>
    <div style="display:flex;gap:.6rem">
        <button class="btn dark" type="submit">Simpan</button>
        <a class="btn line" href="{{ route('admin.services.index') }}">Batal</a>
    </div>
</form>
@endsection
