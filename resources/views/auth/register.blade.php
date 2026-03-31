@extends('layouts.app')
 
@section('content')
 
<div class="row justify-content-center">
    <div class="col-md-5">
 
        <div class="text-center mb-4">
            <h2 class="page-title text-white">
                <i class="bi bi-person-plus me-2 text-warning"></i>Бүртгүүлэх
            </h2>
            <p class="text-white-50">Шинэ бүртгэл үүсгэж захиалга хийнэ үү</p>
        </div>
 
        <div class="glass-card p-4">
            <form method="POST" action="/register">
                @csrf
 
                <div class="mb-4">
                    <label class="form-label-custom">Овог нэр</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-control-custom @error('name') is-invalid-custom @enderror"
                           placeholder="Жишээ: Болд Батаа" autofocus>
                    @error('name')
                        <small class="text-danger-custom mt-1 d-block">{{ $message }}</small>
                    @enderror
                </div>
 
                <div class="mb-4">
                    <label class="form-label-custom">И-мэйл хаяг</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="form-control-custom @error('email') is-invalid-custom @enderror"
                           placeholder="example@mail.com">
                    @error('email')
                        <small class="text-danger-custom mt-1 d-block">{{ $message }}</small>
                    @enderror
                </div>
 
                <div class="mb-4">
                    <label class="form-label-custom">Нууц үг</label>
                    <input type="password" name="password"
                           class="form-control-custom @error('password') is-invalid-custom @enderror"
                           placeholder="Хамгийн багадаа 8 тэмдэгт">
                    @error('password')
                        <small class="text-danger-custom mt-1 d-block">{{ $message }}</small>
                    @enderror
                </div>
 
                <div class="mb-4">
                    <label class="form-label-custom">Нууц үг давтах</label>
                    <input type="password" name="password_confirmation"
                           class="form-control-custom"
                           placeholder="Нууц үгээ давтан оруулна уу">
                </div>
 
                <button type="submit" class="btn btn-glow w-100 py-3 fw-bold">
                    <i class="bi bi-person-check me-2"></i>Бүртгүүлэх
                </button>
            </form>
 
            <hr class="divider my-4">
 
            <p class="text-center text-white-50 mb-0">
                Бүртгэлтэй юу?
                <a href="/login" class="text-primary fw-bold text-decoration-none">Нэвтрэх</a>
            </p>
        </div>
 
    </div>
</div>
 
@endsection
 