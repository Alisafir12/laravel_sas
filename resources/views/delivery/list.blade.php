<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الطلبات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f8f9fa; }
        .card { box-shadow:0 10px 30px rgba(0,0,0,0.06); }
        table thead th { white-space: nowrap; }
        .badge-status { font-size: .85rem; }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="m-0">قائمة الطلبات</h3>
        <a class="btn btn-success" href="/delivery">إنشاء طلب جديد</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle m-0" id="deliveriesTable">
                    <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>نوع</th>
                        <th>التحميل</th>
                        <th>التسليم 1</th>
                        <th>التسليم 2</th>
                        <th>الشاحنة</th>
                        <th>العدد</th>
                        <th>الموعد</th>
                        <th>الحمولة</th>
                        <th>القيمة</th>
                        <th>المسار</th>
                        <th>السعر</th>
                        <th>الحالة</th>
                        <th>تاريخ الإنشاء</th>
                    </tr>
                    </thead>
                    <tbody id="deliveriesBody">
                        <tr><td colspan="14" class="text-center py-4">جاري التحميل...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-between">
            <div id="paginationInfo" class="small text-muted"></div>
            <div>
                <button class="btn btn-outline-secondary btn-sm" id="prevBtn">السابق</button>
                <button class="btn btn-outline-secondary btn-sm" id="nextBtn">التالي</button>
            </div>
        </div>
    </div>
</div>
<script>
    const bodyEl = document.getElementById('deliveriesBody');
    const infoEl = document.getElementById('paginationInfo');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    let currentPage = 1;

    function fmtNum(n){ return Number(n).toFixed(2); }
    function limit(str, n){ if(!str) return ''; return str.length>n? str.slice(0,n)+'…' : str; }
    function fmtDate(iso){ if(!iso) return ''; return new Date(iso).toLocaleDateString('ar-SA'); }
    function fmtTime(iso){ if(!iso) return ''; return new Date(iso).toLocaleTimeString('ar-SA',{hour:'2-digit',minute:'2-digit'}); }

    async function load(page=1){
        bodyEl.innerHTML = '<tr><td colspan="14" class="text-center py-4">جاري التحميل...</td></tr>';
        const res = await fetch(`/api/deliveries?page=${page}`);
        const json = await res.json();
        const rows = json.data;
        currentPage = json.meta.current_page;
        infoEl.textContent = `الصفحة ${json.meta.current_page} من ${json.meta.last_page} - إجمالي ${json.meta.total}`;
        prevBtn.disabled = (json.links.prev === null);
        nextBtn.disabled = (json.links.next === null);

        if(!rows || rows.length === 0){
            bodyEl.innerHTML = '<tr><td colspan="14" class="text-center py-4">لا توجد طلبات</td></tr>';
            return;
        }

        bodyEl.innerHTML = rows.map(d => {
            const truck = d.truck_type || {};
            const dateStr = fmtDate(d.pickup_date) + '<br><small class="text-muted">' + fmtTime(d.pickup_time) + '</small>';
            const secondStop = d.delivery_location_2 ? `<br><small class=\"text-muted\">→ ${Number(d.delivery_lat_2||0).toFixed(5)}, ${Number(d.delivery_lng_2||0).toFixed(5)}</small>` : '';
            const pathStr = `<small class=\"text-muted\">${Number(d.loading_lat).toFixed(5)}, ${Number(d.loading_lng).toFixed(5)}</small><br><small class=\"text-muted\">→ ${Number(d.delivery_lat_1).toFixed(5)}, ${Number(d.delivery_lng_1).toFixed(5)}</small>${secondStop}`;
            return `<tr>
                <td>${d.id}</td>
                <td>${d.delivery_type === 'single' ? 'موقع واحد' : 'موقعين'}</td>
                <td title="${d.loading_location}">${limit(d.loading_location,22)}</td>
                <td title="${d.delivery_location_1}">${limit(d.delivery_location_1,22)}</td>
                <td title="${d.delivery_location_2 || ''}">${limit(d.delivery_location_2 || '',22)}</td>
                <td>${truck.name_ar || ''}</td>
                <td>${d.quantity}</td>
                <td>${dateStr}</td>
                <td title="${d.cargo_type}">${limit(d.cargo_type,16)}</td>
                <td>${fmtNum(d.cargo_value)}</td>
                <td>${pathStr}</td>
                <td class="fw-bold">${fmtNum(d.total_price)}</td>
                <td><span class="badge text-bg-secondary badge-status">${d.status}</span></td>
                <td><small>${fmtDate(d.created_at)} ${fmtTime(d.created_at)}</small></td>
            </tr>`;
        }).join('');
    }

    prevBtn.addEventListener('click', ()=>{ if(currentPage>1) load(currentPage-1); });
    nextBtn.addEventListener('click', ()=>{ load(currentPage+1); });
    load(1);
</script>
</body>
</html>
