<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'delivery_type' => $this->delivery_type,
            'loading_location' => $this->loading_location,
            'loading_lat' => (string) $this->loading_lat,
            'loading_lng' => (string) $this->loading_lng,
            'delivery_location_1' => $this->delivery_location_1,
            'delivery_lat_1' => (string) $this->delivery_lat_1,
            'delivery_lng_1' => (string) $this->delivery_lng_1,
            'delivery_location_2' => $this->delivery_location_2,
            'delivery_lat_2' => $this->delivery_lat_2 ? (string) $this->delivery_lat_2 : null,
            'delivery_lng_2' => $this->delivery_lng_2 ? (string) $this->delivery_lng_2 : null,
            'truck_type' => [
                'id' => $this->truckType?->id,
                'name_ar' => $this->truckType?->name_ar,
                'name_en' => $this->truckType?->name_en,
                'description_ar' => $this->truckType?->description_ar,
                'description_en' => $this->truckType?->description_en,
                'capacity' => $this->truckType?->capacity,
                'base_price' => (string) $this->truckType?->base_price,
                'price_per_km' => (string) $this->truckType?->price_per_km,
                'is_active' => (bool) $this->truckType?->is_active,
                'created_at' => optional($this->truckType?->created_at)?->toJSON(),
                'updated_at' => optional($this->truckType?->updated_at)?->toJSON(),
            ],
            'quantity' => (int) $this->quantity,
            'pickup_date' => optional($this->pickup_date)?->toJSON(),
            'pickup_time' => optional($this->pickup_time)?->toJSON(),
            'cargo_type' => $this->cargo_type,
            'cargo_value' => (string) $this->cargo_value,
            'total_price' => (string) $this->total_price,
            'status' => $this->status,
            'user_id' => $this->user_id,
            'created_at' => optional($this->created_at)?->toJSON(),
            'updated_at' => optional($this->updated_at)?->toJSON(),
            'user' => $this->whenLoaded('user'),
        ];
    }
}


