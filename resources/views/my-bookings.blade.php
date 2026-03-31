@extends('layouts.app')
 
@section('content')
 
<div class="page-header mb-4">
    <h2 class="page-title text-white">
        <i class="bi bi-journal-check me-2 text-warning"></i>Миний захиалгууд
    </h2>
    <p class="text-white-50">Таны бүх захиалгуудын жагсаалт</p>
</div>
 
@if(session('success'))
    <div class="alert-custom alert-success-custom mb-4">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif
 
@if($bookings->isEmpty())
    <div class="glass-card p-5 text-center">
        <i class="bi bi-calendar-x text-white-50" style="font-size: 3rem;"></i>
        <h5 class="text-white mt-3">Захиалга байхгүй байна</h5>
        <p class="text-white-50">Та одоогоор захиалга хийгээгүй байна.</p>
        <a href="/book" class="btn btn-glow px-4 mt-2">
            <i class="bi bi-plus-circle me-2"></i>Захиалга хийх
        </a>
    </div>
@else
    <div class="d-flex flex-column gap-3">
        @foreach($bookings as $booking)
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h5 class="text-white fw-bold mb-1">{{ $booking->hall }}</h5>
                    <div class="d-flex gap-3 flex-wrap">
                        <span class="text-white-50 small">
                            <i class="bi bi-calendar3 me-1"></i>{{ $booking->date }}
                        </span>
                        <span class="text-white-50 small">
                            <i class="bi bi-clock me-1"></i>{{ $booking->time_slot }}
                        </span>
                        <span class="text-white-50 small">
                            <i class="bi bi-hourglass me-1"></i>{{ $booking->duration }} цаг
                        </span>
                        <span class="text-white-50 small">
                            <i class="bi bi-people me-1"></i>{{ $booking->participants }} хүн
                        </span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="total-price" style="font-size: 1.3rem;">${{ $booking->total_price }}</span>
                    <span class="status-badge {{ $booking->statusBadge() }}">
                        {{ $booking->statusLabel() }}
                    </span>
                    @if($booking->status !== 'cancelled')
                    <form method="POST" action="/bookings/{{ $booking->id }}/cancel"
                          onsubmit="return confirm('Захиалгыг цуцлах уу?')">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-glass py-1 px-3">
                            <i class="bi bi-x-circle me-1"></i>Цуцлах
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @if($booking->purpose)
            <p class="text-white-50 small mt-2 mb-0">
                <i class="bi bi-chat-text me-1"></i>{{ $booking->purpose }}
            </p>
            @endif
        </div>
        @endforeach
    </div>
 
    <div class="text-center mt-4">
        <a href="/book" class="btn btn-glow px-4">
            <i class="bi bi-plus-circle me-2"></i>Шинэ захиалга хийх
        </a>
    </div>
@endif
 
@endsection
 