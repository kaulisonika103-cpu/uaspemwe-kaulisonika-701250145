<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        return view('admin.services.index', ['services' => Service::withCount('orders')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.services.form', ['service' => new Service(['unit' => 'kg', 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        Service::create($this->validated($request));
        return redirect()->route('admin.services.index')->with('ok', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->validated($request));
        return redirect()->route('admin.services.index')->with('ok', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        if ($service->orders()->exists()) {
            return back()->with('err', 'Layanan sudah dipakai pesanan, nonaktifkan saja agar riwayat tetap aman.');
        }
        $service->delete();
        return back()->with('ok', 'Layanan dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:300'],
            'price' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'in:kg,pcs,m2'],
            'duration' => ['required', 'string', 'max:50'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
