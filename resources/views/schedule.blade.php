@extends('layouts.app')
 
@section('content')
 
<div class="page-header mb-4">
    <h2 class="page-title text-white">
        <i class="bi bi-calendar3 me-2 text-warning"></i>Хуваарь
    </h2>
    <p class="text-white-50">Бүх спортын танхимуудын цагийн хуваарийг харах</p>
</div>
 
<!-- FILTER -->
<div class="glass-card p-3 mb-3">
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <span class="text-white-50 small me-1">Танхим:</span>
        <button class="btn btn-glow btn-sm filter-btn active" data-hall="all">Бүгд</button>
        <button class="btn btn-glass btn-sm filter-btn" data-hall="a">Hall A</button>
        <button class="btn btn-glass btn-sm filter-btn" data-hall="b">Hall B</button>
        <button class="btn btn-glass btn-sm filter-btn" data-hall="c">Hall C</button>
    </div>
</div>
 
<!-- DAY SELECTOR -->
<div class="glass-card p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center">
        <button id="prevDay" class="btn btn-glass btn-sm px-3">
            <i class="bi bi-chevron-left"></i>
        </button>
        <div class="text-white fw-bold fs-5" id="dayText">📅 Monday</div>
        <button id="nextDay" class="btn btn-glass btn-sm px-3">
            <i class="bi bi-chevron-right"></i>
        </button>
    </div>
</div>
 
<!-- TABLE -->
<div class="glass-card p-3">
    <div class="table-responsive">
        <table class="w-100 schedule-table">
            <thead>
                <tr>
                    <th class="schedule-th time-col">Цаг</th>
                    <th class="schedule-th hall-header hall-a">
                        Hall A<br>
                        <small class="fw-normal opacity-75">50 хүн · 🏀 Бөмбөгбөмбөг</small>
                    </th>
                    <th class="schedule-th hall-header hall-b">
                        Hall B<br>
                        <small class="fw-normal opacity-75">30 хүн · 🏸 Бадминтон</small>
                    </th>
                    <th class="schedule-th hall-header hall-c">
                        Hall C<br>
                        <small class="fw-normal opacity-75">100 хүн · 🎪 Арга хэмжээ</small>
                    </th>
                </tr>
            </thead>
            <tbody>
                @for ($i = 8; $i <= 21; $i++)
                <tr class="schedule-row">
                    <td class="schedule-td time-col fw-semibold">
                        {{ sprintf('%02d', $i) }}:00
                    </td>
                    <td class="schedule-td hall hall-a"></td>
                    <td class="schedule-td hall hall-b"></td>
                    <td class="schedule-td hall hall-c"></td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>
</div>
 
@endsection
 
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
 
    const data = {
        Monday:    { a: {9:"Basketball Club",10:"Basketball Club"}, b: {14:"Badminton Team"}, c: {18:"Арга хэмжээ"} },
        Tuesday:   { a: {11:"School Team"}, b: {9:"Training"}, c: {} },
        Wednesday: { a: {}, b: {15:"Tournament"}, c: {12:"Event"} },
        Thursday:  { a: {8:"Morning Club"}, b: {}, c: {} },
        Friday:    { a: {18:"League Match"}, b: {}, c: {} },
        Saturday:  { a: {}, b: {}, c: {10:"Том арга хэмжээ"} },
        Sunday:    { a: {}, b: {}, c: {} }
    };
 
    function renderTable(day) {
        document.querySelectorAll("tbody tr").forEach(row => {
            let time = parseInt(row.querySelector('.time-col').innerText);
            ['a','b','c'].forEach((hall, i) => {
                let cell = row.querySelectorAll('.hall')[i];
                if (data[day][hall][time]) {
                    cell.innerHTML = `<div class="booked">Захиалгатай<br><small>${data[day][hall][time]}</small></div>`;
                } else {
                    cell.innerHTML = `<div class="available">Сул</div>`;
                }
            });
        });
    }
 
    // Filter
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('btn-glow');
                b.classList.add('btn-glass');
            });
            this.classList.remove('btn-glass');
            this.classList.add('btn-glow');
 
            let hall = this.dataset.hall;
            document.querySelectorAll('.hall, .hall-header').forEach(el => {
                el.style.display = (hall === 'all' || el.classList.contains('hall-' + hall)) ? '' : 'none';
            });
        });
    });
 
    // Day switch
    const days = ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"];
    let cur = 0;
 
    function updateDay() {
        document.getElementById('dayText').innerText = "📅 " + days[cur];
        renderTable(days[cur]);
    }
 
    document.getElementById('nextDay').onclick = () => { cur = (cur + 1) % 7; updateDay(); };
    document.getElementById('prevDay').onclick = () => { cur = (cur - 1 + 7) % 7; updateDay(); };
 
    updateDay();
});
</script>
@endpush
 