<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'order_code',
        'outlet_id',
        'outlet_name_snapshot',
        'customer_name',
        'customer_whatsapp',
        'pickup_address',
        'pickup_date',
        'pickup_time',
        'completion_action',
        'speed_type',
        'notes',
        'total_price',
        'status',
        'ordered_at',
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'total_price' => 'float',
        'ordered_at' => 'datetime',
    ];

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    public function getFormattedWhatsappAttribute(): string
    {
        $num = preg_replace('/[^0-9]/', '', $this->customer_whatsapp);
        if (str_starts_with($num, '0')) {
            $num = '62' . substr($num, 1);
        }
        return $num;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'draft_wa' => 'bg-amber-50 text-amber-800 border-amber-300',
            'Menunggu Konfirmasi' => 'bg-amber-100 text-amber-800 border-amber-300',
            'Dijemput Kurir', 'Dijemput' => 'bg-sky-100 text-[#0284C7] border-sky-300',
            'Sedang Dicuci', 'Diproses' => 'bg-blue-100 text-[#0B1F3A] border-blue-300',
            'Siap Diantar / Diambil' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'Selesai' => 'bg-emerald-600 text-white border-emerald-600',
            'Dibatalkan' => 'bg-slate-200 text-slate-700 border-slate-300',
            default => 'bg-slate-100 text-slate-800 border-slate-300',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft_wa' => 'Draft / Menunggu WA',
            default => $this->status,
        };
    }

    public static function generateOrderCode(): string
    {
        $lastId = (int) (self::lockForUpdate()->max('id') ?? 0);
        $num = $lastId + 1;

        do {
            $code = 'ORD-' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
            $num++;
        } while (self::where('order_code', $code)->exists());

        return $code;
    }
}
