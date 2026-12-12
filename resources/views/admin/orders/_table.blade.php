<div class="tablebox">
    <table>
        <thead>
            <tr><th>Kode</th><th>Pelanggan</th><th>Layanan</th><th>Total</th><th>Status</th><th>Bayar</th></tr>
        </thead>
        <tbody>
        @forelse ($orders as $o)
            <tr>
                <td><a class="code" href="{{ route('admin.orders.show', $o) }}">{{ $o->code }}</a></td>
                <td>{{ $o->customer_name }}<br><small style="color:var(--slate)">{{ $o->phone }}</small></td>
                <td>{{ $o->service->name }}<br><small style="color:var(--slate)">{{ rtrim(rtrim($o->qty, '0'), '.') }} {{ $o->service->unit }}</small></td>
                <td>{{ rupiah($o->total) }}</td>
                <td><span class="badge {{ $o->status === 'selesai' ? 'ok' : ($o->status === 'menunggu' ? 'gold' : 'navy') }}">{{ $o->status_label }}</span></td>
                <td><span class="badge {{ $o->paid ? 'ok' : 'gold' }}">{{ $o->paid ? 'Lunas' : 'Belum' }}</span></td>
            </tr>
        @empty
            <tr><td colspan="6" style="text-align:center;color:var(--slate);padding:2rem">Belum ada pesanan. Buat pesanan pertama dari tombol "Pesanan baru".</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
