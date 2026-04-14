<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Setting;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'nama',
        'category_id',
        'berat',
        'karat',
        'stok',
        'harga', 
        'deskripsi',
        'gambar',
        'is_new',
        'is_featured',
        'is_best_seller'
    ];

    protected $casts = [
        'berat' => 'decimal:2',
        'is_new' => 'boolean',
        'is_featured' => 'boolean',
        'is_best_seller' => 'boolean'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class);
    }

    public function reviews()
{
    return $this->hasMany(\App\Models\Review::class);
}

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeNewArrivals($query, $limit = 6)
    {
        return $query->where('is_new', true)
                     ->orWhere('created_at', '>=', now()->subDays(30))
                     ->latest()
                     ->limit($limit);
    }

    public function scopeFeatured($query, $limit = 3)
    {
        return $query->where('is_featured', true)
                     ->orWhere('is_new', true)
                     ->latest()
                     ->limit($limit);
    }

    public function getHargaFinalAttribute()
{
    $setting = Setting::first();

    $goldPrice = $setting ? $setting->gold_price : 0;

    return $this->harga + $goldPrice;
}
}