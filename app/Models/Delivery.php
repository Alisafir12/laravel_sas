<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Delivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'delivery_type', // 'single' or 'multiple'
        'loading_location',
        'loading_lat',
        'loading_lng',
        'delivery_location_1',
        'delivery_lat_1',
        'delivery_lng_1',
        'delivery_location_2',
        'delivery_lat_2',
        'delivery_lng_2',
        'truck_type',
        'quantity',
        'pickup_date',
        'pickup_time',
        'cargo_type',
        'cargo_value',
        'total_price',
        'status',
        'user_id'
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'pickup_time' => 'datetime',
        'cargo_value' => 'decimal:2',
        'total_price' => 'decimal:2',
        'loading_lat' => 'decimal:8',
        'loading_lng' => 'decimal:8',
        'delivery_lat_1' => 'decimal:8',
        'delivery_lng_1' => 'decimal:8',
        'delivery_lat_2' => 'decimal:8',
        'delivery_lng_2' => 'decimal:8',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function truckType()
    {
        return $this->belongsTo(TruckType::class, 'truck_type');
    }
}
