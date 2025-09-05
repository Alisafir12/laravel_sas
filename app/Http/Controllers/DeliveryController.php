<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\TruckType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\DeliveryResource;

class DeliveryController extends Controller
{
    /**
     * عرض صفحة الطلب الرئيسية
     */
    public function index()
    {
        $truckTypes = TruckType::where('is_active', true)->get();
        return view('delivery.index', compact('truckTypes'));
    }

    /**
     * عرض صفحة إنشاء طلب جديد
     */
    public function create()
    {
        $truckTypes = TruckType::where('is_active', true)->get();
        return view('delivery.create', compact('truckTypes'));
    }

    /**
     * حفظ الطلب الجديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'delivery_type' => 'required|in:single,multiple',
            'loading_location' => 'required|string|max:255',
            'loading_lat' => 'required|numeric|between:-90,90',
            'loading_lng' => 'required|numeric|between:-180,180',
            'delivery_location_1' => 'required|string|max:255',
            'delivery_lat_1' => 'required|numeric|between:-90,90',
            'delivery_lng_1' => 'required|numeric|between:-180,180',
            'delivery_location_2' => 'nullable|string|max:255',
            'delivery_lat_2' => 'nullable|numeric|between:-90,90',
            'delivery_lng_2' => 'nullable|numeric|between:-180,180',
            'truck_type' => 'required|exists:truck_types,id',
            'quantity' => 'required|integer|min:1|max:10',
            'pickup_date' => 'required|date|after:today',
            'pickup_time' => 'required|date_format:H:i',
            'cargo_type' => 'required|string|max:500',
            'cargo_value' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();
        
        // حساب السعر الإجمالي
        $truckType = TruckType::find($request->truck_type);
        $basePrice = $truckType->base_price;
        $pricePerKm = $truckType->price_per_km;
        
        // حساب المسافة (مثال بسيط - يمكن تحسينه)
        $distance = $this->calculateDistance(
            $request->loading_lat, $request->loading_lng,
            $request->delivery_lat_1, $request->delivery_lng_1
        );
        
        if ($request->delivery_type === 'multiple' && $request->delivery_location_2) {
            $distance += $this->calculateDistance(
                $request->delivery_lat_1, $request->delivery_lng_1,
                $request->delivery_lat_2, $request->delivery_lng_2
            );
        }
        
        $totalPrice = ($basePrice + ($pricePerKm * $distance)) * $request->quantity;
        
        $data['total_price'] = $totalPrice;
        $data['status'] = 'pending';
        $data['user_id'] = auth()->id();

        $delivery = Delivery::create($data);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء الطلب بنجاح',
            'delivery' => $delivery,
            'total_price' => $totalPrice
        ]);
    }

    /**
     * عرض تفاصيل الطلب
     */
    public function show(Delivery $delivery)
    {
        return view('delivery.show', compact('delivery'));
    }

    /**
     * الحصول على أنواع الشاحنات
     */
    public function getTruckTypes()
    {
        $truckTypes = TruckType::where('is_active', true)->get();
        return response()->json($truckTypes);
    }

    /**
     * API: جميع الطلبات
     */
    public function apiDeliveries()
    {
        $deliveries = Delivery::with(['truckType', 'user'])->latest()->paginate(20);
        return DeliveryResource::collection($deliveries)
            ->response()
            ->setEncodingOptions(JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    /**
     * صفحة: جدول الطلبات
     */
    public function list()
    {
        $deliveries = Delivery::with(['truckType', 'user'])->latest()->paginate(15);
        return view('delivery.list', compact('deliveries'));
    }

    /**
     * حساب المسافة بين نقطتين
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  
                cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;
        return $miles * 1.609344; // تحويل إلى كيلومترات
    }
}
