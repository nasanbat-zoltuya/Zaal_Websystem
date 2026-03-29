@extends('layouts.app')

@section('content')

<!-- TITLE -->
<h2 class="fw-bold text-white">Hall Schedule</h2>
<p class="text-white mb-4">
    Бүх спортын танхимуудын цагийн хуваарийг харах
</p>

<!-- FILTER -->
<div class="card p-4 mb-4">
    <h6 class="mb-3">Filter by Hall</h6>

    <div class="d-flex gap-2">
        <button class="btn btn-primary btn-sm filter-btn" data-hall="all">All Halls</button>
        <button class="btn btn-outline-secondary btn-sm filter-btn" data-hall="a">Hall A</button>
        <button class="btn btn-outline-secondary btn-sm filter-btn" data-hall="b">Hall B</button>
        <button class="btn btn-outline-secondary btn-sm filter-btn" data-hall="c">Hall C</button>
    </div>
</div>

<!-- DAY SELECTOR -->
<div class="card p-3 mb-4 d-flex justify-content-between align-items-center">
    <button id="prevDay" class="btn btn-light">←</button>

    <div class="fw-bold" id="dayText">📅 Monday</div>

    <button id="nextDay" class="btn btn-light">→</button>
</div>

<!-- TABLE -->
<div class="card p-4">
<table class="table align-middle text-center">

<thead class="table-light">
<tr>
    <th>Time</th>

    <th class="hall-header hall-a">
        Hall A <br>
        <small class="text-muted">Capacity: 50 | Basketball</small>
    </th>

    <th class="hall-header hall-b">
        Hall B <br>
        <small class="text-muted">Capacity: 30 | Badminton</small>
    </th>

    <th class="hall-header hall-c">
        Hall C <br>
        <small class="text-muted">Capacity: 100 | Events</small>
    </th>
</tr>
</thead>

<tbody>
@for ($i = 8; $i <= 21; $i++)
<tr>
    <td class="fw-semibold">{{ $i }}:00</td>

    <td class="hall hall-a"></td>
    <td class="hall hall-b"></td>
    <td class="hall hall-c"></td>

</tr>
@endfor
</tbody>

</table>
</div>

@endsection


@push('scripts')
<script>

document.addEventListener("DOMContentLoaded", function() {

    /* ================= DATA ================= */
    const scheduleData = {
        Monday: {
            a: {9: "Basketball Club", 10: "Basketball Club"},
            b: {14: "Badminton Team"},
            c: {18: "Community Event"}
        },
        Tuesday: {
            a: {11: "School Team"},
            b: {9: "Training"},
            c: {}
        },
        Wednesday: {
            a: {},
            b: {15: "Tournament"},
            c: {12: "Event"}
        },
        Thursday: {
            a: {8: "Morning Club"},
            b: {},
            c: {}
        },
        Friday: {
            a: {18: "League Match"},
            b: {},
            c: {}
        },
        Saturday: {
            a: {},
            b: {},
            c: {10: "Big Event"}
        },
        Sunday: {
            a: {},
            b: {},
            c: {}
        }
    };

    /* ================= TABLE RENDER ================= */
    function renderTable(day) {

        document.querySelectorAll("tbody tr").forEach(row => {
            let time = parseInt(row.children[0].innerText);

            ['a','b','c'].forEach((hall, index) => {
                let cell = row.children[index + 1];

                if (scheduleData[day][hall][time]) {
                    cell.innerHTML = `
                        <div class="booked">
                            Booked <br>
                            <small>${scheduleData[day][hall][time]}</small>
                        </div>
                    `;
                } else {
                    cell.innerHTML = `<div class="available">Available</div>`;
                }
            });
        });

    }

    /* ================= FILTER ================= */
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {

            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('btn-primary');
                b.classList.add('btn-outline-secondary');
            });

            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-primary');

            let hall = this.dataset.hall;

            document.querySelectorAll('.hall, .hall-header').forEach(el => {
                if (hall === 'all') {
                    el.style.display = '';
                } else {
                    if (el.classList.contains('hall-' + hall)) {
                        el.style.display = '';
                    } else {
                        el.style.display = 'none';
                    }
                }
            });

        });
    });

    /* ================= DAY SWITCH ================= */
    const days = ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"];
    let currentDay = 0;

    const dayText = document.getElementById('dayText');

    function updateDay() {
        let day = days[currentDay];
        dayText.innerText = "📅 " + day;
        renderTable(day);
    }

    document.getElementById('nextDay').onclick = () => {
        currentDay = (currentDay + 1) % 7;
        updateDay();
    };

    document.getElementById('prevDay').onclick = () => {
        currentDay = (currentDay - 1 + 7) % 7;
        updateDay();
    };

    /* INIT */
    updateDay();

});

</script>
@endpush