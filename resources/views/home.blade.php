@extends('layouts.app')

@section('content')

<div class="text-center py-5 bg-primary text-white rounded-4">
    <h1 class="display-4 fw-bold">Book Your Sports Hall</h1>
    <p>Easy, fast, and convenient online booking system</p>

    <a href="/schedule" class="btn btn-light me-2">View Schedule</a>
    <a href="/book" class="btn btn-outline-light">Book Now</a>
</div>

<div class="row mt-5 g-4">
    <div class="col-md-4">
        <div class="card p-4 text-center">
            <h5>Easy Booking</h5>
            <p>Book your hall in few clicks</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 text-center">
            <h5>Real-time Availability</h5>
            <p>See available slots instantly</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 text-center">
            <h5>Secure & Reliable</h5>
            <p>Your data is safe</p>
        </div>
    </div>
</div>

@endsection