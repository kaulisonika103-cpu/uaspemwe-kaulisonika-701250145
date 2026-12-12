<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUSES = [
        'menunggu' => 'Menunggu dijemput',
        'dicuci' => 'Sedang dicuci',
        'disetrika' => 'Sedang disetrika',
        'siap' => 'Siap diambil / diantar',
        'selesai' => 'Selesai',
    ];

    protected $fillable = [
        'code', 'customer_name', 'phone', 'address', 'service_id',
        'qty', 'unit_price', 'total', 'status', 'paid', 'notes', 'source',
    ];

    protected function casts(): array
    {
        return ['qty' => 'decimal:1', 'paid' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->code ??= self::makeCode();
        });
    }

    public static function makeCode(): string
    {
        do {
            $code = 'ML-'.now()->format('ymd').'-'.strtoupper(Str::random(4));
        } while (self::where('code', $code)->exists());

        return $code;
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getWhatsappAttribute(): string
    {
        $n = preg_replace('/\D/', '', $this->phone);
        return str_starts_with($n, '0') ? '62'.substr($n, 1) : $n;
    }
}
