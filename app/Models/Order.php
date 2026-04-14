<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\User;
use App\Models\OrderItem;
use App\Models\Province;
use App\Models\Regency;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total',
        'status',
        'resi',
        'phone',
        'postcode',
        'address_detail',
        'province_id',
        'regency_id',
        'district_id',
        'village_id',
        'shipping_cost', // Tambahkan baris ini
        'distance',      // Tambahkan baris ini
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION USER
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION ORDER ITEMS
    |--------------------------------------------------------------------------
    */

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION PROVINCE
    |--------------------------------------------------------------------------
    */

    public function province()
    {
        return $this->belongsTo(Province::class,'province_id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION REGENCY
    |--------------------------------------------------------------------------
    */

    public function regency()
    {
        return $this->belongsTo(Regency::class,'regency_id');
    }

}
