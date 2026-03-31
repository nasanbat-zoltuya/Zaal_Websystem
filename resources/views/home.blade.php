@extends('layouts.app')
 
@section('content')
 
<!-- HERO -->
<div class="hero-section text-center">
    <div class="hero-badge mb-3">
        <i class="bi bi-stars me-1"></i> Online Booking System
    </div>
    <h1 class="hero-title">Book Your <span class="text-gradient">Sports Hall</span></h1>
    <p class="hero-sub">Хялбар, хурдан, найдвартай онлайн захиалгын систем.<br>Өөрт тохирох цагийг сонгоод нэг минутын дотор захиалаарай.</p>
 
    <div class="d-flex justify-content-center gap-3 flex-wrap mt-4">
        <a href="/schedule" class="btn btn-glass px-4 py-2">
            <i class="bi bi-calendar3 me-2"></i>Хуваарь харах
        </a>
        <a href="/book" class="btn btn-glow px-4 py-2">
            <i class="bi bi-lightning-charge me-2"></i>Одоо захиалах
        </a>
    </div>
 
    <!-- Stats row -->
    <div class="stats-row mt-5">
        <div class="stat-item">
            <div class="stat-num">3</div>
            <div class="stat-label">Танхим</div>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <div class="stat-num">14</div>
            <div class="stat-label">Цагийн slot</div>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <div class="stat-num">7</div>
            <div class="stat-label">Өдөр/7 хоног</div>
        </div>
    </div>
</div>
 
<!-- FEATURE CARDS -->
<div class="row mt-5 g-4">
    <div class="col-md-4">
        <div class="feature-card">
            <div class="feature-icon" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                <i class="bi bi-cursor-fill"></i>
            </div>
            <h5 class="feature-title">Хялбар захиалга</h5>
            <p class="feature-desc">Хэдхэн товшилтоор танхимаа захиалаарай. Бүртгэл шаардлагагүй.</p>
        </div>
    </div>
 
    <div class="col-md-4">
        <div class="feature-card">
            <div class="feature-icon" style="background: linear-gradient(135deg, #10b981, #047857);">
                <i class="bi bi-activity"></i>
            </div>
            <h5 class="feature-title">Цаг хугацаа харах</h5>
            <p class="feature-desc">Бодит цагт боломжтой slot-уудыг шалгаад захиалаарай.</p>
        </div>
    </div>
 
    <div class="col-md-4">
        <div class="feature-card">
            <div class="feature-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                <i class="bi bi-shield-check-fill"></i>
            </div>
            <h5 class="feature-title">Найдвартай & Аюулгүй</h5>
            <p class="feature-desc">Таны мэдээлэл 100% аюулгүй. Найдвартай систем.</p>
        </div>
    </div>
</div>
 
<!-- HALLS PREVIEW -->
<div class="mt-5">
    <h4 class="section-title text-white mb-4">
        <i class="bi bi-building me-2 text-warning"></i>Манай танхимууд
    </h4>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="hall-card">
                <div class="hall-badge">90,000₮/цаг</div>
                <h5 class="hall-name">Hall A</h5>
                <p class="hall-info"><i class="bi bi-people-fill me-1 text-primary"></i> 50 хүн багтаана</p>
                <p class="hall-info"><i class="bi bi-dribbble me-1 text-primary"></i> Спорт заал</p>
                <a href="/book?hall=a" class="btn btn-sm btn-glow w-100 mt-2">Захиалах</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="hall-card">
                <div class="hall-badge">80,000₮/цаг</div>
                <h5 class="hall-name">Hall B</h5>
                <p class="hall-info"><i class="bi bi-people-fill me-1 text-primary"></i> 30 хүн багтаана</p>
                <p class="hall-info"><i class="bi bi-controller me-1 text-primary"></i> Бадминтон</p>
                <a href="/book?hall=b" class="btn btn-sm btn-glow w-100 mt-2">Захиалах</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="hall-card">
                <div class="hall-badge">100,000₮/цаг</div>
                <h5 class="hall-name">Hall C</h5>
                <p class="hall-info"><i class="bi bi-people-fill me-1 text-primary"></i> 100 хүн багтаана</p>
                <p class="hall-info"><i class="bi bi-calendar-event me-1 text-primary"></i> Арга хэмжээ</p>
                <a href="/book?hall=c" class="btn btn-sm btn-glow w-100 mt-2">Захиалах</a>
            </div>
        </div>
    </div>
</div>
 
@endsection
 