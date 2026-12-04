<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Outlet extends Model
{
    use HasFactory;

    protected $table = 'outlets';

    protected $fillable = [
        'name',
        'slug',
        'address',
        'opening_hours',
        'whatsapp',
        'latitude',
        'longitude',
        'maps_url',
        'image',
        'is_active',
    ];

    protected $appends = [
        'directions_url',
        'image_url',
        'formatted_whatsapp',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'is_active' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!empty($this->image)) {
            if (str_starts_with($this->image, 'http')) {
                return $this->image;
            }
            if (file_exists(public_path('storage/' . $this->image))) {
                return asset('storage/' . $this->image);
            }
        }
        return null;
    }

    public function getFormattedWhatsappAttribute(): string
    {
        $num = preg_replace('/[^0-9]/', '', $this->whatsapp);
        if (str_starts_with($num, '0')) {
            $num = '62' . substr($num, 1);
        }
        return $num;
    }

    public function getDirectionsUrlAttribute(): string
    {
        if (!empty($this->maps_url)) {
            return $this->maps_url;
        }

        if ($this->latitude && $this->longitude) {
            return "https://www.google.com/maps/search/?api=1&query={$this->latitude},{$this->longitude}";
        }

        $query = urlencode(trim($this->name . ' ' . $this->address));
        return "https://www.google.com/maps/search/?api=1&query={$query}";
    }
}
