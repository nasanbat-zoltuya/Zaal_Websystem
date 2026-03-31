@extends('layouts.app')

@section('content')

<div class="page-header mb-4">
    <h2 class="page-title text-white">
        <i class="bi bi-plus-circle me-2 text-warning"></i>Заал захиалах
    </h2>
    <p class="text-white-50">Зааланд захиалга хийхийн тулд доорх мэдээллийг бөглөнө үү</p>
</div>

@if(session('success'))
<div class="alert-custom alert-success-custom mb-4">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
</div>
@endif

<div class="row g-4">

    {{-- ===== LEFT: FORM ===== --}}
    <div class="col-lg-7">
        <div class="glass-card p-4">

            <h5 class="section-label mb-4">
                <span class="step-badge">1</span> Заал & Цаг сонгох
            </h5>

            <form method="POST" action="/book">
                @csrf

                {{-- HALL SELECT --}}
                <div class="mb-4">
                    <label class="form-label-custom">Заал сонгох</label>
                    <select id="hall" name="hall" class="form-control-custom @error('hall') is-invalid-custom @enderror">
                        <option value="Hall A" data-price="90000" {{ old('hall') == 'Hall A' ? 'selected' : '' }}>
                            🏀 М.Заал — Заал A · Сагсан бөмбөг (90,000₮/цаг)
                        </option>
                        <option value="Hall B" data-price="80000" {{ old('hall') == 'Hall B' ? 'selected' : '' }}>
                            🏸 М.Заал — Заал B · Бадминтон (80,000₮/цаг)
                        </option>
                        <option value="Hall C" data-price="100000" {{ old('hall') == 'Hall C' ? 'selected' : '' }}>
                            🎪 М.Заал — Заал C · Арга хэмжээ (100,000₮/цаг)
                        </option>
                    </select>
                    @error('hall') <small class="text-danger-custom mt-1 d-block">{{ $message }}</small> @enderror
                </div>

                {{-- HALL PREVIEW --}}
                <div class="mb-4">
                    <div class="hall-preview-item" id="preview-a">
                        <div class="hall-preview-img">
                            <img src="{{ asset('images/hall_a.jpg') }}" alt="Заал A"
                                 onerror="this.src='https://images.unsplash.com/photo-1546519638-68e109498ffc?w=600&q=80'">
                            <div class="hall-preview-badge">90,000₮/цаг</div>
                        </div>
                        <div class="hall-preview-info">
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="info-chip"><i class="bi bi-people-fill me-1"></i>50 хүн</span>
                                <span class="info-chip"><i class="bi bi-dribbble me-1"></i>Сагсан бөмбөг</span>
                                <span class="info-chip"><i class="bi bi-rulers me-1"></i>28×15м</span>
                            </div>
                            <div class="location-box mt-3">
                                <i class="bi bi-geo-alt-fill text-warning me-1"></i>
                                <span class="text-white-50 small">Эрдэнэт хот, Баян-Өндөр сум, М.Заал байр 1-р давхар</span>
                                <a href="https://maps.google.com" target="_blank" class="map-link ms-2">
                                    <i class="bi bi-map me-1"></i>Газрын зураг
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="hall-preview-item d-none" id="preview-b">
                        <div class="hall-preview-img">
                            <img src="{{ asset('images/hall_b.jpg') }}" alt="Заал B"
                                 onerror="this.src='https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=600&q=80'">
                            <div class="hall-preview-badge">80,000₮/цаг</div>
                        </div>
                        <div class="hall-preview-info">
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="info-chip"><i class="bi bi-people-fill me-1"></i>30 хүн</span>
                                <span class="info-chip"><i class="bi bi-controller me-1"></i>Бадминтон</span>
                                <span class="info-chip"><i class="bi bi-rulers me-1"></i>16×8м</span>
                            </div>
                            <div class="location-box mt-3">
                                <i class="bi bi-geo-alt-fill text-warning me-1"></i>
                                <span class="text-white-50 small">Эрдэнэт хот, Баян-Өндөр сум, М.Заал байр 2-р давхар</span>
                                <a href="https://maps.google.com" target="_blank" class="map-link ms-2">
                                    <i class="bi bi-map me-1"></i>Газрын зураг
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="hall-preview-item d-none" id="preview-c">
                        <div class="hall-preview-img">
                            <img src="{{ asset('images/hall_c.jpg') }}" alt="Заал C"
                                 onerror="this.src='https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=600&q=80'">
                            <div class="hall-preview-badge">100,000₮/цаг</div>
                        </div>
                        <div class="hall-preview-info">
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="info-chip"><i class="bi bi-people-fill me-1"></i>100 хүн</span>
                                <span class="info-chip"><i class="bi bi-calendar-event me-1"></i>Арга хэмжээ</span>
                                <span class="info-chip"><i class="bi bi-rulers me-1"></i>40×25м</span>
                            </div>
                            <div class="location-box mt-3">
                                <i class="bi bi-geo-alt-fill text-warning me-1"></i>
                                <span class="text-white-50 small">Эрдэнэт хот, Баян-Өндөр сум, М.Заал байр 1-р давхар (том заал)</span>
                                <a href="https://maps.google.com" target="_blank" class="map-link ms-2">
                                    <i class="bi bi-map me-1"></i>Газрын зураг
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DATE --}}
                <div class="mb-4">
                    <label class="form-label-custom">Огноо</label>
                    <input type="date" id="date" name="date" value="{{ old('date') }}"
                           class="form-control-custom @error('date') is-invalid-custom @enderror"
                           min="{{ date('Y-m-d') }}">
                    @error('date') <small class="text-danger-custom mt-1 d-block">{{ $message }}</small> @enderror
                </div>

                {{-- START TIME --}}
                <div class="mb-4">
                    <label class="form-label-custom">
                        Эхлэх цаг
                        <span class="text-white-50 fw-normal small ms-1">— хэдэн цагаас эхлэх вэ?</span>
                    </label>
                    <select id="startTime" name="start_time"
                            class="form-control-custom @error('time_slot') is-invalid-custom @enderror">
                        @for($h = 8; $h <= 21; $h++)
                            <option value="{{ $h }}">{{ sprintf('%02d', $h) }}:00</option>
                        @endfor
                    </select>
                    @error('time_slot') <small class="text-danger-custom mt-1 d-block">{{ $message }}</small> @enderror
                </div>

                {{-- DURATION --}}
                <div class="mb-2">
                    <label class="form-label-custom">
                        Хугацаа (цаг)
                        <span class="text-white-50 fw-normal small ms-1">— хэдэн цаг үргэлжлэх вэ?</span>
                    </label>
                    <div class="duration-pills">
                        @foreach([1,2,3,4,5] as $d)
                        <input type="radio" class="btn-check" name="duration"
                               id="dur{{ $d }}" value="{{ $d }}"
                               {{ old('duration', 1) == $d ? 'checked' : '' }}>
                        <label class="btn btn-duration" for="dur{{ $d }}">{{ $d }}ц</label>
                        @endforeach
                    </div>
                    @error('duration') <small class="text-danger-custom mt-1 d-block">{{ $message }}</small> @enderror
                </div>

                {{-- TIME SLOT RESULT --}}
                <div class="time-result-box mb-4">
                    <i class="bi bi-clock-fill text-warning me-2"></i>
                    <span class="text-white-50 small">Захиалгын хугацаа:</span>
                    <span id="timeSlotDisplay" class="text-white fw-bold ms-2">08:00 — 09:00</span>
                    <input type="hidden" name="time_slot" id="timeSlotHidden" value="08:00 — 09:00">
                </div>

                <hr class="divider my-4">

                <h5 class="section-label mb-4">
                    <span class="step-badge">2</span> Холбоо барих мэдээлэл
                </h5>

                <div class="mb-3">
                    <label class="form-label-custom">Овог нэр</label>
                    <input name="full_name" value="{{ old('full_name', auth()->user()->name ?? '') }}"
                           class="form-control-custom @error('full_name') is-invalid-custom @enderror"
                           placeholder="Жишээ: Болд Батаа" required>
                    @error('full_name') <small class="text-danger-custom mt-1 d-block">{{ $message }}</small> @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label-custom">И-мэйл</label>
                        <input name="email" type="email"
                               value="{{ old('email', auth()->user()->email ?? '') }}"
                               class="form-control-custom @error('email') is-invalid-custom @enderror"
                               placeholder="example@mail.com" required>
                        @error('email') <small class="text-danger-custom mt-1 d-block">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Утасны дугаар</label>
                        <input name="phone" type="tel" value="{{ old('phone') }}"
                               class="form-control-custom @error('phone') is-invalid-custom @enderror"
                               placeholder="99xxxxxx" required>
                        @error('phone') <small class="text-danger-custom mt-1 d-block">{{ $message }}</small> @enderror
                    </div>
                </div>

                <hr class="divider my-4">

                <h5 class="section-label mb-4">
                    <span class="step-badge">3</span> Нэмэлт мэдээлэл
                </h5>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label-custom">Оролцогчдын тоо</label>
                        <input name="participants" type="number" value="{{ old('participants') }}"
                               class="form-control-custom @error('participants') is-invalid-custom @enderror"
                               placeholder="Жишээ: 10" min="1" required>
                        @error('participants') <small class="text-danger-custom mt-1 d-block">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Захиалгын зорилго</label>
                        <input name="purpose" value="{{ old('purpose') }}"
                               class="form-control-custom"
                               placeholder="Тэмцээн, дасгал жишээ нь">
                    </div>
                </div>

                <button type="submit" class="btn btn-glow w-100 py-3 fw-bold fs-5">
                    <i class="bi bi-check2-circle me-2"></i>Захиалга батлах
                </button>

            </form>
        </div>
    </div>

    {{-- ===== RIGHT: SUMMARY ===== --}}
    <div class="col-lg-5">
        <div class="glass-card p-4 sticky-top mb-3" style="top:80px">
            <h6 class="section-label mb-3">
                <i class="bi bi-receipt me-2"></i>Захиалгын хураангуй
            </h6>

            <div class="summary-row">
                <span class="summary-label">Заал</span>
                <span id="summaryHall" class="summary-value">М.Заал — Заал A</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Огноо</span>
                <span id="summaryDate" class="summary-value">—</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Цаг</span>
                <span id="summaryTime" class="summary-value">08:00 — 09:00</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Хугацаа</span>
                <span id="summaryDuration" class="summary-value">1 цаг</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Цагийн үнэ</span>
                <span id="summaryRate" class="summary-value">90,000₮</span>
            </div>

            <hr class="divider my-3">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="text-white fw-bold">Нийт дүн</span>
                <span id="total" class="total-price">90,000₮</span>
            </div>

            {{-- Байршил --}}
            <div class="location-summary">
                <div class="d-flex align-items-start gap-2 mb-2">
                    <i class="bi bi-geo-alt-fill text-warning mt-1"></i>
                    <div>
                        <p class="text-white fw-semibold mb-0 small">М.Заал байршил</p>
                        <p class="text-white-50 small mb-0">Эрдэнэт хот, Баян-Өндөр сум</p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-telephone-fill text-warning"></i>
                    <span class="text-white-50 small">+976 9900-0000</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clock-fill text-warning"></i>
                    <span class="text-white-50 small">Ажлын цаг: 08:00 — 22:00</span>
                </div>
                <a href="https://maps.google.com" target="_blank" class="btn btn-glass w-100 mt-3 btn-sm">
                    <i class="bi bi-map me-2"></i>Google Maps-д харах
                </a>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
// ===== PRICES =====
const PRICES = { 'Hall A': 90000, 'Hall B': 80000, 'Hall C': 100000 };
const NAMES  = { 'Hall A': 'М.Заал — Заал A', 'Hall B': 'М.Заал — Заал B', 'Hall C': 'М.Заал — Заал C' };
const CLOSE_HOUR = 22; // Хаах цаг

// Elements
const hallSel    = document.getElementById('hall');
const startSel   = document.getElementById('startTime');
const dateInput  = document.getElementById('date');
const slotDisplay  = document.getElementById('timeSlotDisplay');
const slotHidden   = document.getElementById('timeSlotHidden');

// ===== FORMAT helpers =====
function fmt(h) { return String(h).padStart(2, '0') + ':00'; }
function fmtMoney(n) { return n.toLocaleString('mn-MN') + '₮'; }

// ===== UPDATE DURATION OPTIONS =====
// Эхлэх цаг өөрчлөгдөхөд хэдэн цаг авах боломжтойг шалгана
function updateDurationOptions() {
    let start = parseInt(startSel.value);
    let maxHours = CLOSE_HOUR - start; // хэдэн цаг авч болох дээд хязгаар

    document.querySelectorAll('input[name="duration"]').forEach(radio => {
        let label = document.querySelector('label[for="' + radio.id + '"]');
        let val   = parseInt(radio.value);

        if (val > maxHours) {
            // Боломжгүй цаг — disable
            radio.disabled = true;
            label.style.opacity = '0.3';
            label.style.cursor  = 'not-allowed';
            if (radio.checked) {
                // Сонгосон байсан бол боломжтой сүүлийнх руу шилж
                let available = document.querySelector('input[name="duration"]:not(:disabled)');
                if (available) available.checked = true;
            }
        } else {
            radio.disabled = false;
            label.style.opacity = '1';
            label.style.cursor  = 'pointer';
        }
    });

    updateSummary();
}

// ===== UPDATE SUMMARY =====
function updateSummary() {
    let hall     = hallSel.value;
    let start    = parseInt(startSel.value);
    let durRadio = document.querySelector('input[name="duration"]:checked:not(:disabled)');
    if (!durRadio) durRadio = document.querySelector('input[name="duration"]:not(:disabled)');
    let dur      = durRadio ? parseInt(durRadio.value) : 1;
    let end      = start + dur;

    // Time slot string
    let slotStr = fmt(start) + ' — ' + fmt(end);
    slotDisplay.innerText   = slotStr;
    slotHidden.value        = slotStr;

    // Price
    let price = PRICES[hall] || 90000;
    let total = price * dur;

    // Summary update
    document.getElementById('summaryHall').innerText     = NAMES[hall] || hall;
    document.getElementById('summaryDate').innerText     = dateInput.value || '—';
    document.getElementById('summaryTime').innerText     = slotStr;
    document.getElementById('summaryDuration').innerText = dur + ' цаг';
    document.getElementById('summaryRate').innerText     = fmtMoney(price) + '/цаг';
    document.getElementById('total').innerText           = fmtMoney(total);
}

// ===== HALL PREVIEW =====
function updatePreview() {
    document.querySelectorAll('.hall-preview-item').forEach(el => el.classList.add('d-none'));
    let key = hallSel.value === 'Hall A' ? 'a' : hallSel.value === 'Hall B' ? 'b' : 'c';
    document.getElementById('preview-' + key)?.classList.remove('d-none');
    updateSummary();
}

// ===== EVENT LISTENERS =====
hallSel.addEventListener('change', updatePreview);
startSel.addEventListener('change', updateDurationOptions);
dateInput.addEventListener('change', updateSummary);
document.querySelectorAll('input[name="duration"]').forEach(r => {
    r.addEventListener('change', updateSummary);
});

// ===== INIT =====
updateDurationOptions();
updatePreview();
</script>
@endpush