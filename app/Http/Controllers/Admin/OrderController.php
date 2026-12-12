<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('service')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->q.'%';
                $q->where(fn ($w) => $w->where('code', 'like', $term)
                    ->orWhere('customer_name', 'like', $term)
                    ->orWhere('phone', 'like', $term));
            })
            ->latest()->paginate(12)->withQueryString();

        return view('admin.orders.index', ['orders' => $orders]);
    }

    public function create()
    {
        return view('admin.orders.create', ['services' => Service::where('is_active', true)->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'service_id' => ['required', 'exists:services,id'],
            'qty' => ['required', 'numeric', 'min:0.5', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $service = Service::findOrFail($data['service_id']);
        $order = Order::create($data + [
            'unit_price' => $service->price,
            'total' => (int) round($data['qty'] * $service->price),
            'status' => 'dicuci',
            'paid' => $request->boolean('paid'),
            'source' => 'admin',
        ]);

        return redirect()->route('admin.orders.show', $order)->with('ok', 'Pesanan '.$order->code.' dibuat.');
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('service')]);
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(Order::STATUSES))],
            'qty' => ['required', 'numeric', 'min:0.5', 'max:500'],
        ]);

        $order->update([
            'status' => $data['status'],
            'qty' => $data['qty'],
            'total' => (int) round($data['qty'] * $order->unit_price),
            'paid' => $request->boolean('paid'),
        ]);

        return back()->with('ok', 'Pesanan diperbarui.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('ok', 'Pesanan dihapus.');
    }
}
