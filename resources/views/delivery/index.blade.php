<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تطبيق التوصيل</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .header {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 1rem 0;
        }
        
        .logo {
            font-size: 2rem;
            font-weight: bold;
        }
        
        .language-btn {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            margin: 0 0.25rem;
        }
        
        .language-btn.active {
            background: rgba(255,255,255,0.4);
        }
        
        .banner {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            text-align: center;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }
        
        .banner h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .order-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .tab-active {
            color: #28a745;
            border-bottom: 3px solid #28a745;
            padding-bottom: 0.5rem;
        }
        
        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem;
            margin-bottom: 1rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
        
        .map-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            margin-top: 0.5rem;
        }
        
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .quantity-btn {
            width: 40px;
            height: 40px;
            border: 2px solid #28a745;
            background: white;
            color: #28a745;
            border-radius: 5px;
            font-size: 1.2rem;
            font-weight: bold;
        }
        
        .quantity-display {
            width: 60px;
            height: 40px;
            border: 2px solid #28a745;
            background: white;
            color: #28a745;
            border-radius: 5px;
            text-align: center;
            font-size: 1.2rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: bold;
            width: 100%;
            margin-top: 1rem;
        }
        
        .submit-btn:hover {
            background: linear-gradient(135deg, #218838, #1ea085);
            transform: translateY(-2px);
        }
        
        .delivery-type-radio {
            display: flex;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .radio-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .radio-option input[type="radio"] {
            width: 20px;
            height: 20px;
            accent-color: #28a745;
        }
        
        .location-fields {
            display: none;
        }
        
        .location-fields.active {
            display: block;
        }

        /* Bottom sheet for trucks */
        .sheet {
            position: fixed;
            left: 0;
            right: 0;
            bottom: -100%;
            background: #fff;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
            box-shadow: 0 -10px 30px rgba(0,0,0,0.15);
            transition: bottom 0.25s ease-out;
            z-index: 1056;
        }
        .sheet.show { bottom: 0; }
        .sheet-header { padding: 1rem; border-bottom: 1px solid #eee; text-align: center; font-weight: 600; }
        .sheet-list { max-height: 60vh; overflow-y: auto; }
        .sheet-item { padding: 1rem; border-bottom: 1px solid #f2f2f2; display: flex; justify-content: space-between; align-items: center; cursor: pointer; }
        .sheet-item:hover { background: #f9f9f9; }
        .sheet-backdrop { position: fixed; inset: 0; background: rgba(0,0,0,0.35); display: none; z-index: 1055; }
        .sheet-backdrop.show { display: block; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <button class="btn btn-light rounded-circle">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-light">تسجيل الدخول</button>
                </div>
                <div class="col-md-3 text-center">
                    <button class="language-btn">EN</button>
                    <button class="language-btn active">AR</button>
                </div>
                <div class="col-md-3 text-end">
                    <div class="logo">
                        <i class="fas fa-truck"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Banner -->
    <div class="banner">
        <div class="container">
            <h1>انقل بضاعتك وحمولتك أينما ترغب بطريقه سهلة وآمنة</h1>
        </div>
    </div>

    <!-- Order Form -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="order-card">
                    <!-- Order Tab -->
                    <div class="text-center mb-4">
                        <h3 class="tab-active d-inline-block">أطلب الآن</h3>
                    </div>

                    <form id="deliveryForm">
                        @csrf
                        
                        <!-- Delivery Type Selection -->
                        <div class="delivery-type-radio">
                            <div class="radio-option">
                                <input type="radio" id="single" name="delivery_type" value="single" checked>
                                <label for="single">موقع توصيل واحد</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="multiple" name="delivery_type" value="multiple">
                                <label for="multiple">موقعين توصيل</label>
                            </div>
                        </div>

                        <!-- Loading Location -->
                        <div class="mb-3">
                            <label for="loading_location" class="form-label">موقع التحميل</label>
                            <input type="text" class="form-control" id="loading_location" name="loading_location" placeholder="اختر موقع التحميل" readonly>
                            <input type="hidden" id="loading_lat" name="loading_lat">
                            <input type="hidden" id="loading_lng" name="loading_lng">
                            <button type="button" class="map-btn" onclick="openMap('loading')">
                                <i class="fas fa-map-marker-alt"></i> خريطة
                            </button>
                        </div>

                        <!-- Delivery Location 1 -->
                        <div class="mb-3">
                            <label for="delivery_location_1" class="form-label">موقع التسليم 1</label>
                            <input type="text" class="form-control" id="delivery_location_1" name="delivery_location_1" placeholder="اختر موقع التسليم" readonly>
                            <input type="hidden" id="delivery_lat_1" name="delivery_lat_1">
                            <input type="hidden" id="delivery_lng_1" name="delivery_lng_1">
                            <button type="button" class="map-btn" onclick="openMap('delivery1')">
                                <i class="fas fa-map-marker-alt"></i> خريطة
                            </button>
                        </div>

                        <!-- Delivery Location 2 (Hidden by default) -->
                        <div class="mb-3 location-fields" id="delivery_location_2_container">
                            <label for="delivery_location_2" class="form-label">موقع التسليم 2</label>
                            <input type="text" class="form-control" id="delivery_location_2" name="delivery_location_2" placeholder="اختر موقع التسليم الثاني" readonly>
                            <input type="hidden" id="delivery_lat_2" name="delivery_lat_2">
                            <input type="hidden" id="delivery_lng_2" name="delivery_lng_2">
                            <button type="button" class="map-btn" onclick="openMap('delivery2')">
                                <i class="fas fa-map-marker-alt"></i> خريطة
                            </button>
                        </div>

                        <!-- Truck Type (Bottom Sheet Style) -->
                        <div class="mb-3">
                            <label class="form-label">اختر الشاحنة</label>
                            <input type="text" id="truck_type_display" class="form-control" placeholder="اختر نوع الشاحنة" readonly onclick="openTruckSheet()">
                            <select class="form-select d-none" id="truck_type" name="truck_type" required>
                                <option value="">اختر نوع الشاحنة</option>
                                @foreach($truckTypes as $truckType)
                                    <option value="{{ $truckType->id }}" data-name="{{ $truckType->name_ar }} - {{ $truckType->capacity }}" data-base-price="{{ $truckType->base_price }}" data-price-per-km="{{ $truckType->price_per_km }}">
                                        {{ $truckType->name_ar }} - {{ $truckType->capacity }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Quantity -->
                        <div class="mb-3">
                            <label class="form-label">العدد</label>
                            <div class="quantity-controls">
                                <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">-</button>
                                <div class="quantity-display" id="quantity-display">1</div>
                                <button type="button" class="quantity-btn" onclick="changeQuantity(1)">+</button>
                            </div>
                            <input type="hidden" id="quantity" name="quantity" value="1">
                        </div>

                        <!-- Date and Time -->
                        <div class="mb-3">
                            <label for="pickup_date" class="form-label">تاريخ ووقت</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="date" class="form-control" id="pickup_date" name="pickup_date" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="time" class="form-control" id="pickup_time" name="pickup_time" required>
                                </div>
                            </div>
                        </div>

                        <!-- Cargo Type (Bottom Sheet Style) -->
                        <div class="mb-3">
                            <label class="form-label">نوع الحمولة</label>
                            <input type="text" id="cargo_type_display" class="form-control" placeholder="اختر نوع الحمولة" readonly onclick="openCargoSheet()">
                            <input type="hidden" id="cargo_type" name="cargo_type" required>
                            <div id="cargo_other_wrapper" class="mt-2" style="display:none;">
                                <input type="text" id="cargo_type_other" class="form-control" placeholder="اكتب نوع الحمولة" oninput="syncCargoOther()">
                            </div>
                        </div>

                        <!-- Cargo Value -->
                        <div class="mb-3">
                            <label for="cargo_value" class="form-label">أدخل قيمة بضاعتك</label>
                            <input type="number" class="form-control" id="cargo_value" name="cargo_value" placeholder="أدخل القيمة بالريال" min="0" step="0.01" required>
                        </div>

                        <!-- Submit Button -->
                        <div class="alert alert-info" id="estimateBox" style="display:none;">
                            <div><strong>المسافة التقريبية:</strong> <span id="distance-km">0</span> كم</div>
                            <div><strong>السعر المتوقع:</strong> <span id="estimated-price">0</span> ريال</div>
                        </div>

                        <button type="submit" class="submit-btn">
                            تنفيذ الطلب 
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Modal -->
    <div class="modal fade" id="mapModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">اختر الموقع</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="map" style="height: 400px; width: 100%;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" onclick="confirmLocation()">تأكيد الموقع</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Truck Bottom Sheet -->
    <div class="sheet-backdrop" id="truckBackdrop" onclick="closeTruckSheet()"></div>
    <div class="sheet" id="truckSheet" role="dialog" aria-modal="true">
        <div class="sheet-header">اختر حجم الشاحنة</div>
        <div class="sheet-list" id="truckList">
            @foreach($truckTypes as $truckType)
                <div class="sheet-item" onclick="selectTruck('{{ $truckType->id }}', '{{ $truckType->name_ar }} - {{ $truckType->capacity }}', {{ $truckType->base_price }}, {{ $truckType->price_per_km }})">
                    <div class="d-flex align-items-center gap-2">
                        @if($truckType->icon_url)
                            <img src="{{ $truckType->icon_url }}" alt="truck" style="width:32px;height:32px;object-fit:contain;filter: grayscale(0%);">
                        @endif
                        <div>{{ $truckType->name_ar }} - {{ $truckType->capacity }}</div>
                    </div>
                    <div class="text-muted">{{ number_format($truckType->base_price, 2) }} + {{ number_format($truckType->price_per_km, 2) }}/كم</div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Cargo Bottom Sheet -->
    <div class="sheet-backdrop" id="cargoBackdrop" onclick="closeCargoSheet()"></div>
    <div class="sheet" id="cargoSheet" role="dialog" aria-modal="true">
        <div class="sheet-header">اختر نوع الحمولة؟</div>
        <div class="sheet-list">
            <div class="sheet-item" onclick="selectCargo('مواد غذائية')">مواد غذائية</div>
            <div class="sheet-item" onclick="selectCargo('مواد بناء')">مواد بناء</div>
            <div class="sheet-item" onclick="selectCargo('قطع غيار سيارات')">قطع غيار سيارات</div>
            <div class="sheet-item" onclick="selectCargo('عدد وأدوات')">عدد وأدوات</div>
            <div class="sheet-item" onclick="selectCargo('أخرى', true)">أخرى</div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        let map, marker, currentLocationType;
        let mapModalInstance = null;
        let quantity = 1;
        let selectedTruck = { base: 0, perKm: 0 };

        // Initialize map
        function initMap() {
            const defaultLocation = [24.7136, 46.6753]; // Riyadh
            map = L.map('map').setView(defaultLocation, 10);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            map.on('click', function (e) {
                placeMarker(e.latlng);
            });
        }

        function placeMarker(latlng) {
            if (marker) {
                marker.remove();
            }
            marker = L.marker(latlng).addTo(map);
        }

        function openMap(locationType) {
            currentLocationType = locationType;
            const modalEl = document.getElementById('mapModal');
            if (!mapModalInstance) {
                mapModalInstance = new bootstrap.Modal(modalEl, {});
                // عند فتح المودال لأول مرة، أنشئ الخريطة بعد عرض المودال لضمان حساب الأبعاد بشكل صحيح
                modalEl.addEventListener('shown.bs.modal', function () {
                    if (!map) {
                        initMap();
                    } else {
                        map.invalidateSize();
                    }
                });
            }
            mapModalInstance.show();
        }

        function confirmLocation() {
            if (marker) {
                const position = marker.getLatLng();
                const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${position.lat}&lon=${position.lng}`;

                fetch(url, { headers: { 'Accept-Language': 'ar' }})
                    .then(r => r.json())
                    .then(data => {
                        const address = data.display_name || `${position.lat}, ${position.lng}`;
                        switch(currentLocationType) {
                            case 'loading':
                                document.getElementById('loading_location').value = address;
                                document.getElementById('loading_lat').value = position.lat;
                                document.getElementById('loading_lng').value = position.lng;
                                break;
                            case 'delivery1':
                                document.getElementById('delivery_location_1').value = address;
                                document.getElementById('delivery_lat_1').value = position.lat;
                                document.getElementById('delivery_lng_1').value = position.lng;
                                break;
                            case 'delivery2':
                                document.getElementById('delivery_location_2').value = address;
                                document.getElementById('delivery_lat_2').value = position.lat;
                                document.getElementById('delivery_lng_2').value = position.lng;
                                break;
                        }
                        updateEstimate();
                    })
                    .catch(() => {
                        alert('تعذر جلب العنوان، تم حفظ الإحداثيات فقط.');
                    });
            }
            if (mapModalInstance) {
                mapModalInstance.hide();
            }
        }

        function changeQuantity(delta) {
            quantity = Math.max(1, Math.min(10, quantity + delta));
            document.getElementById('quantity').value = quantity;
            document.getElementById('quantity-display').textContent = quantity;
            updateEstimate();
        }

        // Handle delivery type change
        document.querySelectorAll('input[name="delivery_type"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const container = document.getElementById('delivery_location_2_container');
                if (this.value === 'multiple') {
                    container.classList.add('active');
                } else {
                    container.classList.remove('active');
                }
            });
        });

        // قراءة أسعار الشاحنة المختارة
        document.getElementById('truck_type').addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            selectedTruck.base = parseFloat(option.getAttribute('data-base-price') || '0');
            selectedTruck.perKm = parseFloat(option.getAttribute('data-price-per-km') || '0');
            updateEstimate();
        });

        function haversine(lat1, lon1, lat2, lon2) {
            function toRad(x){ return x * Math.PI / 180; }
            const R = 6371; // km
            const dLat = toRad(lat2-lat1);
            const dLon = toRad(lon2-lon1);
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                      Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
                      Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c;
        }

        function updateEstimate() {
            const latA = parseFloat(document.getElementById('loading_lat').value);
            const lngA = parseFloat(document.getElementById('loading_lng').value);
            const latB = parseFloat(document.getElementById('delivery_lat_1').value);
            const lngB = parseFloat(document.getElementById('delivery_lng_1').value);
            const type = document.querySelector('input[name="delivery_type"]:checked').value;
            let distance = 0;

            if (!isNaN(latA) && !isNaN(lngA) && !isNaN(latB) && !isNaN(lngB)) {
                distance = haversine(latA, lngA, latB, lngB);
                if (type === 'multiple') {
                    const latC = parseFloat(document.getElementById('delivery_lat_2').value);
                    const lngC = parseFloat(document.getElementById('delivery_lng_2').value);
                    if (!isNaN(latC) && !isNaN(lngC)) {
                        distance += haversine(latB, lngB, latC, lngC);
                    }
                }
            }

            const price = (selectedTruck.base + selectedTruck.perKm * distance) * quantity;
            if (price > 0) {
                document.getElementById('estimateBox').style.display = 'block';
                document.getElementById('distance-km').textContent = distance.toFixed(2);
                document.getElementById('estimated-price').textContent = price.toFixed(2);
            }
        }

        // Handle form submission
        document.getElementById('deliveryForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // تحقق بسيط قبل الإرسال لضمان تعبئة المواقع المطلوبة
            const deliveryType = document.querySelector('input[name="delivery_type"]:checked').value;
            const missing = [];
            if (!document.getElementById('loading_location').value) missing.push('موقع التحميل');
            if (!document.getElementById('delivery_location_1').value) missing.push('موقع التسليم 1');
            if (deliveryType === 'multiple' && !document.getElementById('delivery_location_2').value) missing.push('موقع التسليم 2');
            if (missing.length) {
                alert('يرجى تحديد الحقول التالية على الخريطة: ' + missing.join('، '));
                return;
            }

            const formData = new FormData(this);
            
            fetch('/delivery', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم إنشاء الطلب بنجاح! السعر الإجمالي: ' + data.total_price + ' ريال');
                    this.reset();
                } else {
                    alert('حدث خطأ: ' + JSON.stringify(data.errors));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ في إرسال الطلب');
            });
        });

        // Set minimum date to tomorrow
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        document.getElementById('pickup_date').min = tomorrow.toISOString().split('T')[0];

        // Bottom sheet controls
        function openTruckSheet() {
            document.getElementById('truckBackdrop').classList.add('show');
            document.getElementById('truckSheet').classList.add('show');
        }
        function closeTruckSheet() {
            document.getElementById('truckBackdrop').classList.remove('show');
            document.getElementById('truckSheet').classList.remove('show');
        }
        window.openTruckSheet = openTruckSheet;
        window.closeTruckSheet = closeTruckSheet;
        window.selectTruck = function(id, label, base, perKm) {
            const select = document.getElementById('truck_type');
            select.value = id;
            document.getElementById('truck_type_display').value = label;
            selectedTruck.base = parseFloat(base);
            selectedTruck.perKm = parseFloat(perKm);
            updateEstimate();
            closeTruckSheet();
        }

        // Cargo sheet controls
        function openCargoSheet() {
            document.getElementById('cargoBackdrop').classList.add('show');
            document.getElementById('cargoSheet').classList.add('show');
        }
        function closeCargoSheet() {
            document.getElementById('cargoBackdrop').classList.remove('show');
            document.getElementById('cargoSheet').classList.remove('show');
        }
        window.openCargoSheet = openCargoSheet;
        window.closeCargoSheet = closeCargoSheet;
        window.selectCargo = function(value, isOther = false) {
            document.getElementById('cargo_type').value = value;
            document.getElementById('cargo_type_display').value = value;
            const wrapper = document.getElementById('cargo_other_wrapper');
            if (isOther) {
                wrapper.style.display = 'block';
                setTimeout(() => document.getElementById('cargo_type_other').focus(), 0);
            } else {
                wrapper.style.display = 'none';
            }
            closeCargoSheet();
        }
        window.syncCargoOther = function() {
            const v = document.getElementById('cargo_type_other').value;
            document.getElementById('cargo_type').value = v || 'أخرى';
            document.getElementById('cargo_type_display').value = v || 'أخرى';
        }
    </script>
</body>
</html>
