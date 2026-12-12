<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@maisonlave.test')],
            ['name' => 'Admin Maison Lavé', 'password' => env('ADMIN_PASSWORD', 'password')]
        );

        $services = [
            ['Cuci Setrika Reguler', 'Pencucian lembut dengan deterjen premium, disetrika rapi dan dilipat.', 8000, 'kg', '2 hari'],
            ['Cuci Setrika Express', 'Layanan prioritas untuk kebutuhan mendesak, selesai di hari yang sama.', 14000, 'kg', '6 jam'],
            ['Dry Cleaning', 'Perawatan khusus jas, gaun, dan pakaian berbahan halus tanpa air.', 35000, 'pcs', '3 hari'],
            ['Bedcover & Selimut', 'Pencucian besar dengan pengeringan sempurna, wangi tahan lama.', 45000, 'pcs', '3 hari'],
            ['Sepatu & Tas', 'Pembersihan dan perawatan detail untuk sepatu dan tas kesayangan.', 55000, 'pcs', '4 hari'],
            ['Setrika Saja', 'Rapi, licin, dan siap pakai tanpa proses pencucian.', 5000, 'kg', '1 hari'],
        ];
        foreach ($services as [$name, $desc, $price, $unit, $dur]) {
            Service::updateOrCreate(['name' => $name], [
                'description' => $desc, 'price' => $price, 'unit' => $unit, 'duration' => $dur, 'is_active' => true,
            ]);
        }

        if (Order::count() === 0) {
            $reg = Service::where('name', 'Cuci Setrika Reguler')->first();
            $dry = Service::where('name', 'Dry Cleaning')->first();
            $demo = [
                ['Anindya Putri', '081234560001', $reg, 4.5, 'dicuci', false],
                ['Raka Pratama', '081234560002', $dry, 2, 'siap', true],
                ['Sekar Wulandari', '081234560003', $reg, 6, 'selesai', true],
            ];
            foreach ($demo as [$n, $p, $s, $q, $st, $paid]) {
                Order::create([
                    'customer_name' => $n, 'phone' => $p, 'service_id' => $s->id, 'qty' => $q,
                    'unit_price' => $s->price, 'total' => (int) round($q * $s->price),
                    'status' => $st, 'paid' => $paid, 'source' => 'admin',
                ]);
            }
        }
    }
}
