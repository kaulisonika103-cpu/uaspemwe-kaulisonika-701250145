@extends('layouts.public')

@section('body')
<header class="top">
    <div class="wrap">
        <a class="brand" href="{{ route('home') }}">{{ config('app.name') }}</a>
        <nav>
            <a href="#layanan">Layanan</a>
            <a href="#proses">Proses</a>
            <a href="{{ route('track') }}">Lacak pesanan</a>
            <a class="btn ghost sm" href="#pesan">Pesan jemput</a>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="wrap">
        <div>
            <h1>Pakaian terbaik Anda layak dirawat dengan sungguh-sungguh.</h1>
            <p class="lead">Deterjen premium, penanganan teliti satu per satu, dan jemput antar tanpa biaya. Anda tinggal menerima pakaian yang bersih, wangi, dan rapi.</p>
            <div class="cta">
                <a class="btn" href="#pesan">Pesan jemput</a>
                <a class="btn ghost" href="#layanan">Lihat layanan dan harga</a>
            </div>
        </div>

        <div class="tag">
            <div class="icons" aria-hidden="true">
                <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 9h24l-3 17H7L4 9Z"/><path d="M9 15c2-2 4 2 7 0s5 2 7 0" /></svg>
                <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M16 5 28 26H4L16 5Z"/></svg>
                <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 22c0-7 6-12 14-12h10v12H4Z"/><path d="M9 26h19"/></svg>
            </div>
            <h2>Sudah memesan?</h2>
            <p>Masukkan kode nota untuk melihat tahap pengerjaan pakaian Anda.</p>
            <form method="get" action="{{ route('track') }}">
                <input name="kode" placeholder="ML-000000-XXXX" aria-label="Kode nota" required>
                <button class="btn dark" type="submit">Lacak pesanan</button>
            </form>
        </div>
    </div>
</section>

<section id="layanan">
    <div class="wrap">
        <div class="head">
            <h2>Layanan dan harga</h2>
            <p>Harga sudah termasuk pencucian, pengeringan, penyetrikaan, dan pengemasan.</p>
        </div>
        <ul class="menu">
            @forelse ($services as $s)
                <li>
                    <div>
                        <h3>{{ $s->name }}</h3>
                        <p>{{ $s->description }}</p>
                    </div>
                    <div class="price">{{ rupiah($s->price) }}<small>per {{ $s->unit }} - selesai {{ $s->duration }}</small></div>
                </li>
            @empty
                <li><p>Daftar layanan akan segera tersedia.</p></li>
            @endforelse
        </ul>
    </div>
</section>

<section id="proses" class="dark-sec">
    <div class="wrap">
        <div class="head">
            <h2>Dari pintu Anda, kembali ke pintu Anda</h2>
        </div>
        <div class="steps">
            <div><h3>Pesan</h3><p>Isi formulir singkat atau hubungi kami lewat WhatsApp.</p></div>
            <div><h3>Jemput</h3><p>Kurir kami datang sesuai jadwal dan menimbang di tempat.</p></div>
            <div><h3>Rawat</h3><p>Dipilah, dicuci, disetrika, dan dikemas dengan standar yang sama setiap hari.</p></div>
            <div><h3>Antar</h3><p>Pakaian kembali dalam kemasan rapi. Pantau tahapnya kapan saja.</p></div>
        </div>
    </div>
</section>

<section id="pesan" class="dark-sec" style="padding-top:0">
    <div class="wrap order-box">
        <div>
            <div class="head" style="margin-bottom:0">
                <h2>Pesan penjemputan</h2>
                <p>Kami akan menghubungi Anda lewat WhatsApp untuk konfirmasi jadwal jemput.</p>
            </div>
            <ul>
                <li>Jemput dan antar gratis</li>
                <li>Timbang di depan Anda</li>
                <li>Pantau status dengan kode nota</li>
            </ul>
        </div>
        <div class="panel">
            @if ($errors->any())
                <div class="flash err">Mohon periksa kembali isian Anda.</div>
            @endif
            <form method="post" action="{{ route('order.store') }}">
                @csrf
                <div class="grid2">
                    <div class="field">
                        <label for="customer_name">Nama</label>
                        <input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required>
                        @error('customer_name')<span class="err">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label for="phone">Nomor WhatsApp</label>
                        <input id="phone" name="phone" inputmode="tel" value="{{ old('phone') }}" required>
                        @error('phone')<span class="err">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="field">
                    <label for="address">Alamat penjemputan</label>
                    <textarea id="address" name="address" required>{{ old('address') }}</textarea>
                    @error('address')<span class="err">{{ $message }}</span>@enderror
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
                        <label for="qty">Perkiraan jumlah (kg atau pcs)</label>
                        <input id="qty" name="qty" type="number" step="0.5" min="0.5" value="{{ old('qty') }}">
                        @error('qty')<span class="err">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="field">
                    <label for="notes">Catatan (opsional)</label>
                    <textarea id="notes" name="notes" style="min-height:70px">{{ old('notes') }}</textarea>
                </div>
                <button class="btn dark" type="submit">Kirim pesanan</button>
            </form>
        </div>
    </div>
</section>

<footer>
    <div class="wrap">
        <div>
            <a class="brand" href="{{ route('home') }}">{{ config('app.name') }}</a>
            <p style="margin-top:.6rem">{{ config('app.business.address') }}<br>{{ config('app.business.hours') }}</p>
        </div>
        <div>
            <p><a href="https://wa.me/{{ config('app.business.phone') }}">Hubungi lewat WhatsApp</a></p>
            <p style="margin-top:.4rem"><a href="{{ route('login') }}">Masuk admin</a></p>
        </div>
    </div>
</footer>
@endsection
