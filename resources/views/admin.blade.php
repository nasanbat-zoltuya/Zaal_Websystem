@extends('layouts.app')

@section('content')

<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="page-title text-white mb-1">
                <i class="bi bi-shield-check me-2 text-warning"></i>Admin Dashboard
            </h2>
            <p class="text-white-50 mb-0">
                <i class="bi bi-person-fill me-1"></i>{{ auth()->user()->name }} &nbsp;·&nbsp;
                <i class="bi bi-calendar3 me-1"></i>{{ now()->format('Y-m-d') }}
            </p>
        </div>
        <span class="badge-custom">
            <i class="bi bi-circle-fill text-success me-1" style="font-size:8px"></i>
            Системийн байдал: Хэвийн
        </span>
    </div>
</div>

@if(session('success'))
<div class="alert-custom alert-success-custom mb-4">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert-custom alert-danger-custom mb-4">
    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
</div>
@endif

{{-- ===== STATS ===== --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-card-icon" style="background:linear-gradient(135deg,#3b82f6,#1d4ed8)">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div class="stat-card-num">{{ $totalBookings }}</div>
            <div class="stat-card-label">Нийт захиалга</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-card-icon" style="background:linear-gradient(135deg,#10b981,#047857)">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-card-num">{{ $totalUsers }}</div>
            <div class="stat-card-label">Хэрэглэгч</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-card-icon" style="background:linear-gradient(135deg,#f59e0b,#d97706)">
                <i class="bi bi-building"></i>
            </div>
            <div class="stat-card-num">{{ $totalHalls }}</div>
            <div class="stat-card-label">Танхим</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-card-icon" style="background:linear-gradient(135deg,#8b5cf6,#6d28d9)">
                <i class="bi bi-currency-dollar"></i>
            </div>
            <div class="stat-card-num">${{ number_format($monthlyRevenue) }}</div>
            <div class="stat-card-label">Энэ сарын орлого</div>
        </div>
    </div>
</div>

{{-- ===== TABS ===== --}}
<ul class="nav nav-pills mb-4 gap-2 flex-wrap">
    <li class="nav-item">
        <button class="nav-link active" onclick="showTab('today', this)">
            <i class="bi bi-sun me-1"></i>Өнөөдөр
            <span class="tab-count">{{ $todayBookings->count() }}</span>
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" onclick="showTab('allbookings', this)">
            <i class="bi bi-list-ul me-1"></i>Бүх захиалга
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" onclick="showTab('cancelled', this)">
            <i class="bi bi-x-circle me-1"></i>Цуцлагдсан
            <span class="tab-count">{{ $cancelledBookings->count() }}</span>
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" onclick="showTab('halls', this)">
            <i class="bi bi-building me-1"></i>Заал
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" onclick="showTab('report', this)">
            <i class="bi bi-bar-chart me-1"></i>Тайлан
        </button>
    </li>
</ul>

<div class="row g-4">
<div class="col-lg-8">

    {{-- ===== ӨНӨӨДӨР ===== --}}
    <div id="today" class="tab-content">
        <div class="glass-card p-4">
            <h5 class="text-white fw-bold mb-4">
                <i class="bi bi-sun me-2 text-warning"></i>
                Өнөөдрийн захиалгууд — {{ now()->format('Y-m-d') }}
            </h5>
            @if($todayBookings->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <p>Өнөөдөр захиалга байхгүй байна</p>
                </div>
            @else
            <div class="table-responsive">
                <table class="table-custom">
                    <thead><tr>
                        <th>Нэр</th><th>Танхим</th>
                        <th>Цаг</th><th>Хугацаа</th>
                        <th>Дүн</th><th>Байдал</th><th>Үйлдэл</th>
                    </tr></thead>
                    <tbody>
                    @foreach($todayBookings as $b)
                    <tr>
                        <td><i class="bi bi-person-circle me-1 text-primary"></i>{{ $b->full_name }}</td>
                        <td>{{ $b->hall }}</td>
                        <td>{{ $b->time_slot }}</td>
                        <td>{{ $b->duration }}ц</td>
                        <td class="text-warning fw-bold">${{ $b->total_price }}</td>
                        <td><span class="status-badge {{ $b->statusBadge() }}">{{ $b->statusLabel() }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                            @if($b->status === 'pending')
                            <form method="POST" action="/admin/bookings/{{ $b->id }}/confirm">
                                @csrf
                                <button class="btn btn-xs btn-success-sm" title="Баталгаажуулах">
                                    <i class="bi bi-check2"></i>
                                </button>
                            </form>
                            @endif
                            @if($b->status !== 'cancelled')
                            <form method="POST" action="/admin/bookings/{{ $b->id }}/cancel">
                                @csrf
                                <button class="btn btn-xs btn-danger-sm" title="Цуцлах">
                                    <i class="bi bi-x"></i>
                                </button>
                            </form>
                            @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    {{-- ===== БҮХ ЗАХИАЛГА ===== --}}
    <div id="allbookings" class="tab-content d-none">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h5 class="text-white fw-bold mb-0">
                    <i class="bi bi-list-ul me-2 text-warning"></i>Бүх захиалга
                </h5>
                <input class="form-control-custom" id="searchInput"
                       style="width:200px" placeholder="🔍 Хайх...">
            </div>
            <div class="table-responsive">
                <table class="table-custom" id="bookingsTable">
                    <thead><tr>
                        <th>Нэр</th><th>Танхим</th>
                        <th>Огноо</th><th>Цаг</th>
                        <th>Дүн</th><th>Байдал</th><th>Үйлдэл</th>
                    </tr></thead>
                    <tbody>
                    @forelse($allBookings as $b)
                    <tr>
                        <td><i class="bi bi-person-circle me-1 text-primary"></i>{{ $b->full_name }}</td>
                        <td>{{ $b->hall }}</td>
                        <td>{{ $b->date }}</td>
                        <td>{{ $b->time_slot }}</td>
                        <td class="text-warning fw-bold">${{ $b->total_price }}</td>
                        <td><span class="status-badge {{ $b->statusBadge() }}">{{ $b->statusLabel() }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                            @if($b->status === 'pending')
                            <form method="POST" action="/admin/bookings/{{ $b->id }}/confirm">
                                @csrf
                                <button class="btn btn-xs btn-success-sm" title="Баталгаажуулах">
                                    <i class="bi bi-check2"></i>
                                </button>
                            </form>
                            @endif
                            @if($b->status !== 'cancelled')
                            <form method="POST" action="/admin/bookings/{{ $b->id }}/cancel">
                                @csrf
                                <button class="btn btn-xs btn-danger-sm" title="Цуцлах">
                                    <i class="bi bi-x"></i>
                                </button>
                            </form>
                            @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-white-50 py-4">Захиалга байхгүй байна</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ===== ЦУЦЛАГДСАН ===== --}}
    <div id="cancelled" class="tab-content d-none">
        <div class="glass-card p-4">
            <h5 class="text-white fw-bold mb-4">
                <i class="bi bi-x-circle me-2" style="color:#f87171"></i>Цуцлагдсан захиалгууд
            </h5>
            @if($cancelledBookings->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-check-circle" style="color:#34d399"></i>
                    <p>Цуцлагдсан захиалга байхгүй байна</p>
                </div>
            @else
            <div class="table-responsive">
                <table class="table-custom">
                    <thead><tr>
                        <th>Нэр</th><th>Танхим</th>
                        <th>Огноо</th><th>Цаг</th><th>Дүн</th>
                    </tr></thead>
                    <tbody>
                    @foreach($cancelledBookings as $b)
                    <tr>
                        <td><i class="bi bi-person-circle me-1 text-primary"></i>{{ $b->full_name }}</td>
                        <td>{{ $b->hall }}</td>
                        <td>{{ $b->date }}</td>
                        <td>{{ $b->time_slot }}</td>
                        <td class="text-white-50">${{ $b->total_price }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    {{-- ===== ТАНХИМ УДИРДАХ ===== --}}
    <div id="halls" class="tab-content d-none">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="text-white fw-bold mb-0">
                    <i class="bi bi-building me-2 text-warning"></i>Заалнууд
                </h5>
                <button class="btn btn-glow btn-sm px-3" onclick="toggleAddHall()">
                    <i class="bi bi-plus me-1"></i>Шинэ танхим
                </button>
            </div>

            {{-- ADD HALL INLINE FORM --}}
            <div id="addHallForm" class="d-none mb-4">
                <div class="add-hall-box">
                    <h6 class="text-white fw-bold mb-3">
                        <i class="bi bi-plus-circle me-2 text-warning"></i>Шинэ заал нэмэх
                    </h6>
                    <form method="POST" action="/admin/halls">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Зааны нэр</label>
                                <input name="name" class="form-control-custom"
                                       placeholder="Жишээ: Hall D" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Багтаамж (хүн)</label>
                                <input name="capacity" type="number" class="form-control-custom"
                                       placeholder="50" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Спортын төрөл</label>
                                <input name="sport" class="form-control-custom"
                                       placeholder="Бөмбөгбөмбөг" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label-custom">Цагийн үнэ ($)</label>
                                <input name="price" type="number" class="form-control-custom"
                                       placeholder="30" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label-custom">Байдал</label>
                                <select name="status" class="form-control-custom">
                                    <option value="active">Нээлттэй</option>
                                    <option value="inactive">Хаалттай</option>
                                </select>
                            </div>
                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-glow px-4">
                                    <i class="bi bi-check2 me-1"></i>Хадгалах
                                </button>
                                <button type="button" class="btn btn-glass px-4"
                                        onclick="toggleAddHall()">Болих</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- HALLS LIST --}}
            @if($halls->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-building"></i>
                    <p>Заал байхгүй байна. Шинэ заал нэмнэ үү.</p>
                </div>
            @else
            <div class="d-flex flex-column gap-3">
                @foreach($halls as $hall)
                <div class="hall-manage-item">
                    <div class="hall-manage-icon">{{ substr($hall->name, -1) }}</div>
                    <div class="flex-grow-1">
                        <h6 class="text-white mb-1 fw-bold">{{ $hall->name }}</h6>
                        <small class="text-white-50">
                            {{ $hall->capacity }} хүн ·
                            {{ $hall->sport }} ·
                            ${{ $hall->price }}/цаг
                        </small>
                    </div>
                    <span class="status-badge {{ $hall->status === 'active' ? 'status-success' : 'status-danger' }}">
                        {{ $hall->status === 'active' ? 'Нээлттэй' : 'Хаалттай' }}
                    </span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- ===== ТАЙЛАН ===== --}}
    <div id="report" class="tab-content d-none">

        {{-- 7 хоногийн тайлан --}}
        <div class="glass-card p-4 mb-4">
            <h5 class="text-white fw-bold mb-4">
                <i class="bi bi-bar-chart me-2 text-warning"></i>Сүүлийн 7 хоногийн тайлан
            </h5>

            {{-- BAR CHART --}}
            <div class="report-chart mb-4">
                @foreach($reportData as $day)
                <div class="report-bar-group">
                    <div class="report-bars">
                        <div class="report-bar confirmed"
                             style="height:{{ $day['confirmed'] > 0 ? max(20, $day['confirmed']*24) : 4 }}px"
                             title="Баталгаажсан: {{ $day['confirmed'] }}"></div>
                        <div class="report-bar cancelled"
                             style="height:{{ $day['cancelled'] > 0 ? max(20, $day['cancelled']*24) : 4 }}px"
                             title="Цуцлагдсан: {{ $day['cancelled'] }}"></div>
                    </div>
                    <div class="report-label">{{ $day['date'] }}</div>
                </div>
                @endforeach
            </div>

            {{-- LEGEND --}}
            <div class="d-flex gap-4 mb-4">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:12px;height:12px;border-radius:3px;background:#10b981"></div>
                    <span class="text-white-50 small">Баталгаажсан</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div style="width:12px;height:12px;border-radius:3px;background:#ef4444"></div>
                    <span class="text-white-50 small">Цуцлагдсан</span>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="table-responsive">
                <table class="table-custom">
                    <thead><tr>
                        <th>Огноо</th><th>Нийт</th>
                        <th>Баталгаажсан</th><th>Цуцлагдсан</th><th>Орлого</th>
                    </tr></thead>
                    <tbody>
                    @foreach($reportData as $day)
                    <tr>
                        <td class="fw-semibold text-white">{{ $day['date'] }}</td>
                        <td class="text-white">{{ $day['total'] }}</td>
                        <td><span class="status-badge status-success">{{ $day['confirmed'] }}</span></td>
                        <td><span class="status-badge status-danger">{{ $day['cancelled'] }}</span></td>
                        <td class="text-warning fw-bold">${{ number_format($day['revenue']) }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Зааламаар тайлан --}}
        <div class="glass-card p-4">
            <h5 class="text-white fw-bold mb-4">
                <i class="bi bi-building me-2 text-warning"></i>Зааламаар тайлан
            </h5>
            <div class="row g-3">
                @foreach($hallReport as $hr)
                <div class="col-md-4">
                    <div class="hall-report-card">
                        <h6 class="text-white fw-bold mb-3">{{ $hr['name'] }}</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-white-50 small">Нийт захиалга</span>
                            <span class="text-white fw-bold">{{ $hr['total'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-white-50 small">Нийт орлого</span>
                            <span class="text-warning fw-bold">${{ number_format($hr['revenue']) }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>

</div>

{{-- ===== RIGHT SIDEBAR ===== --}}
<div class="col-lg-4">

    {{-- Quick actions --}}
    <div class="glass-card p-4 mb-3">
        <h6 class="section-label mb-3">
            <i class="bi bi-lightning me-2"></i>Хурдан үйлдэл
        </h6>
        <div class="d-flex flex-column gap-2">
            <a href="/schedule" class="btn btn-glass w-100 text-start">
                <i class="bi bi-calendar3 me-2 text-primary"></i>Хуваарь харах
            </a>
            <button onclick="showTab('halls', document.querySelectorAll('.nav-pills .nav-link')[3]); setTimeout(toggleAddHall,100)"
                    class="btn btn-glass w-100 text-start">
                <i class="bi bi-plus-circle me-2 text-success"></i>Шинэ заал нэмэх
            </button>
            <button onclick="showTab('report', document.querySelectorAll('.nav-pills .nav-link')[4])"
                    class="btn btn-glass w-100 text-start">
                <i class="bi bi-bar-chart me-2 text-warning"></i>Тайлан харах
            </button>
        </div>
    </div>

    {{-- Today summary --}}
    <div class="glass-card p-4">
        <h6 class="section-label mb-3">
            <i class="bi bi-clock me-2"></i>Өнөөдрийн хураангуй
        </h6>
        <div class="summary-row">
            <span class="summary-label">Нийт захиалга</span>
            <span class="summary-value">{{ $todayBookings->count() }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Баталгаажсан</span>
            <span class="summary-value" style="color:#34d399">
                {{ $todayBookings->where('status','confirmed')->count() }}
            </span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Хүлээгдэж буй</span>
            <span class="summary-value" style="color:#fbbf24">
                {{ $todayBookings->where('status','pending')->count() }}
            </span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Цуцлагдсан</span>
            <span class="summary-value" style="color:#f87171">
                {{ $todayBookings->where('status','cancelled')->count() }}
            </span>
        </div>
        <hr class="divider my-3">
        <div class="d-flex justify-content-between align-items-center">
            <span class="text-white-50 small">Өнөөдрийн орлого</span>
            <span class="total-price" style="font-size:1.4rem">
                ${{ number_format($todayBookings->where('status','confirmed')->sum('total_price')) }}
            </span>
        </div>
    </div>

</div>
</div>

@endsection

@push('scripts')
<script>
// Search
document.getElementById('searchInput')?.addEventListener('input', function () {
    let q = this.value.toLowerCase();
    document.querySelectorAll('#bookingsTable tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
    });
});

// Toggle add hall form
function toggleAddHall() {
    document.getElementById('addHallForm').classList.toggle('d-none');
}
</script>
@endpush