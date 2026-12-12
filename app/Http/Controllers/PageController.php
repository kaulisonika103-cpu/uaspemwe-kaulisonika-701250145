<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home', ['services' => Service::where('is_active', true)->orderBy('price')->get()]);
    }

    public function order(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'service_id' => ['required', 'exists:services,id'],
            'qty' => ['nullable', 'numeric', 'min:0.5', 'max:200'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'customer_name.required' => 'Nama wajib diisi.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'address.required' => 'Alamat penjemputan wajib diisi.',
            'service_id.required' => 'Pilih salah satu layanan.',
        ]);

        $service = Service::where('is_active', true)->findOrFail($data['service_id']);
        $qty = $data['qty'] ?? 1;

        $order = Order::create([
            'customer_name' => $data['customer_name'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'service_id' => $service->id,
            'qty' => $qty,
            'unit_price' => $service->price,
            'total' => (int) round($qty * $service->price),
            'notes' => $data['notes'] ?? null,
            'status' => 'menunggu',
            'source' => 'online',
        ]);

        return redirect()->route('track', ['kode' => $order->code, 'baru' => 1]);
    }

    public function track(Request $request)
    {
        $order = null;
        $kode = strtoupper(trim((string) $request->query('kode')));
        if ($kode !== '') {
            $order = Order::with('service')->where('code', $kode)->first();
        }

        return view('track', ['order' => $order, 'kode' => $kode, 'baru' => $request->boolean('baru')]);
    }
}
