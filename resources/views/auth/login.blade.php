@extends('layouts.app')
 
@section('content')
 
<div class="row justify-content-center">
    <div class="col-md-5">
 
        <div class="text-center mb-4">
            <h2 class="page-title text-white">
                <i class="bi bi-box-arrow-in-right me-2 text-warning"></i>Нэвтрэх
            </h2>
            <p class="text-white-50">Захиалга хийхийн тулд нэвтэрнэ үү</p>
        </div>
 
        @if(session('error'))
            <div class="alert-custom alert-danger-custom mb-3">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
        @endif
 
        <div class="glass-card p-4">
            <form method="POST" action="/login">
                @csrf
 
                <div class="mb-4">
                    <label class="form-label-custom">И-мэйл хаяг</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="form-control-custom @error('email') is-invalid-custom @enderror"
                           placeholder="example@mail.com" autofocus>
                    @error('email')
                        <small class="text-danger-custom mt-1 d-block">{{ $message }}</small>
                    @enderror
                </div>
 
                <div class="mb-4">
                    <label class="form-label-custom">Нууц үг</label>
                    <input type="password" name="password"
                           class="form-control-custom @error('password') is-invalid-custom @enderror"
                           placeholder="••••••••">
                    @error('password')
                        <small class="text-danger-custom mt-1 d-block">{{ $message }}</small>
                    @enderror
                </div>
 
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <label class="d-flex align-items-center gap-2 text-white-50 small cursor-pointer">
                        <input type="checkbox" name="remember" class="form-check-input">
                        Намайг санах
                    </label>
                </div>
 
                <button type="submit" class="btn btn-glow w-100 py-3 fw-bold">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Нэвтрэх
                </button>
            </form>
 
            <hr class="divider my-4">
 
            <p class="text-center text-white-50 mb-0">
                Бүртгэл байхгүй юу?
                <a href="/register" class="text-primary fw-bold text-decoration-none">Бүртгүүлэх</a>
            </p>
        </div>
 
    </div>
</div>
 
@endsection
 