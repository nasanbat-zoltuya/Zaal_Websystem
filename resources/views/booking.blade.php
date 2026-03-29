@extends('layouts.app')

@section('content')

<div class="container py-5">
    <div class="row g-4">

        <!-- LEFT (FORM) -->
        <div class="col-lg-8">
            <div class="card p-4 shadow-sm">

                <h4 class="fw-bold mb-1">Book a Sports Hall</h4>
                <p class="text-muted mb-4">Танхимаа захиалахын тулд доорх мэдээллийг бөглөнө үү</p>

                <form>

                    <!-- Hall -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Hall</label>
                        <select id="hall" class="form-control shadow-sm">
                            <option value="30">Hall A - Capacity: 50 ($30/hr)</option>
                            <option value="20">Hall B - Capacity: 30 ($20/hr)</option>
                            <option value="50">Hall C - Capacity: 100 ($50/hr)</option>
                        </select>
                    </div>

                    <!-- Date + Time -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Date</label>
                            <input type="date" id="date" class="form-control shadow-sm">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Time Slot</label>
                            <select id="time" class="form-control shadow-sm">
                                <option>08:00 - 09:00</option>
                                <option>09:00 - 10:00</option>
                                <option>10:00 - 11:00</option>
                                <option>11:00 - 12:00</option>
                                <option>12:00 - 13:00</option>
                                <option>13:00 - 14:00</option>
                                <option>14:00 - 15:00</option>
                                <option>15:00 - 16:00</option>
                                <option>16:00 - 17:00</option>
                                <option>17:00 - 18:00</option>
                                <option>18:00 - 19:00</option>
                                <option>19:00 - 20:00</option>
                                <option>20:00 - 21:00</option>
                                <option>21:00 - 22:00</option>
                            </select>
                        </div>
                    </div>

                    <!-- Duration -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Duration (hours)</label>
                        <select id="duration" class="form-control shadow-sm">
                            <option value="1">1 hour</option>
                            <option value="2">2 hours</option>
                            <option value="3">3 hours</option>
                            <option value="4">4 hours</option>
                            <option value="5">5 hours</option>
                        </select>
                    </div>

                    <hr>

                    <!-- Contact -->
                    <h6 class="fw-bold mt-4 mb-3">Contact Information</h6>

                    <input class="form-control shadow-sm mb-3" placeholder="Full Name">

                    <div class="row">
                        <div class="col-md-6">
                            <input class="form-control shadow-sm mb-3" placeholder="Email">
                        </div>
                        <div class="col-md-6">
                            <input class="form-control shadow-sm mb-3" placeholder="Phone">
                        </div>
                    </div>

                    <hr>

                    <!-- Additional -->
                    <h6 class="fw-bold mt-4 mb-3">Additional Details</h6>

                    <input class="form-control shadow-sm mb-3" placeholder="Number of Participants">

                    <textarea class="form-control shadow-sm mb-3" placeholder="Purpose of Booking"></textarea>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-2">
                        Confirm Booking
                    </button>

                </form>

            </div>
        </div>

        <!-- RIGHT (SIDEBAR) -->
        <div class="col-lg-4">

            <!-- Hall Info -->
            <div class="card p-3 shadow-sm mb-3">
                <h6 class="fw-bold mb-3">Hall Information</h6>

                <h5 id="hallName">Hall A</h5>
                <p class="text-muted">Capacity info</p>

                <span class="badge bg-light text-dark me-1">Sport</span>
            </div>

            <!-- Summary -->
            <div class="card p-3 shadow-sm">
                <h6 class="fw-bold mb-3">Booking Summary</h6>

                <div class="d-flex justify-content-between">
                    <span class="text-muted">Hall:</span>
                    <b id="summaryHall">Hall A</b>
                </div>

                <div class="d-flex justify-content-between">
                    <span class="text-muted">Time:</span>
                    <b id="summaryTime">08:00 - 09:00</b>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Duration:</span>
                    <b id="summaryDuration">1 hour</b>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <span class="fw-bold">Total:</span>
                    <span id="total" class="text-primary fw-bold fs-5">$30</span>
                </div>
            </div>

        </div>

    </div>
</div>

@endsection


@push('scripts')
<script>

const hall = document.getElementById('hall');
const duration = document.getElementById('duration');
const time = document.getElementById('time');

const summaryHall = document.getElementById('summaryHall');
const summaryTime = document.getElementById('summaryTime');
const summaryDuration = document.getElementById('summaryDuration');
const total = document.getElementById('total');

function updateSummary() {
    let price = parseInt(hall.value);
    let hours = parseInt(duration.value);

    let hallText = hall.options[hall.selectedIndex].text;

    summaryHall.innerText = hallText.split('-')[0];
    summaryTime.innerText = time.value;
    summaryDuration.innerText = hours + " hour(s)";
    total.innerText = "$" + (price * hours);
}

hall.addEventListener('change', updateSummary);
duration.addEventListener('change', updateSummary);
time.addEventListener('change', updateSummary);

</script>
@endpush