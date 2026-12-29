<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessProfile extends Model
{
    use HasFactory;

    protected $table = 'business_profiles';

    protected $fillable = [
        'admin_id',
        'brand_name',
        'logo',
        'hero_title',
        'hero_subtitle',
        'promotion_text',
        'main_whatsapp',
        'pickup_radius',
        'business_address',
        'operating_hours',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo && str_starts_with($this->logo, 'http')) {
            return $this->logo;
        }
        if ($this->logo && file_exists(public_path('storage/' . $this->logo))) {
            return asset('storage/' . $this->logo);
        }
        return null;
    }

    public function getFormattedWhatsappAttribute(): string
    {
        $num = preg_replace('/[^0-9]/', '', $this->main_whatsapp);
        if (str_starts_with($num, '0')) {
            $num = '62' . substr($num, 1);
        }
        return $num;
    }
}
