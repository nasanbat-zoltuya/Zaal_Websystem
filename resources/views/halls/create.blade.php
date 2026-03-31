@extends('layouts.app')
 
@section('content')
 
<div class="page-header mb-4">
    <div class="d-flex align-items-center gap-3">
        <a href="/admin" class="btn btn-glass btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i>Буцах
        </a>
        <div>
            <h2 class="page-title text-white mb-0">
                <i class="bi bi-plus-circle me-2 text-warning"></i>Шинэ танхим нэмэх
            </h2>
        </div>
    </div>
</div>
 
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="glass-card p-4">
 
            <form>
                <div class="mb-4">
                    <label class="form-label-custom">Танхимын нэр</label>
                    <input type="text" class="form-control-custom" placeholder="Жишээ: Hall D">
                </div>
 
                <div class="mb-4">
                    <label class="form-label-custom">Багтаамж (хүн)</label>
                    <input type="number" class="form-control-custom" placeholder="Жишээ: 50">
                </div>
 
                <div class="mb-4">
                    <label class="form-label-custom">Спортын төрөл</label>
                    <input type="text" class="form-control-custom" placeholder="Жишээ: Бөмбөгбөмбөг">
                </div>
 
                <div class="mb-4">
                    <label class="form-label-custom">Цагийн үнэ ($)</label>
                    <input type="number" class="form-control-custom" placeholder="Жишээ: 30">
                </div>
 
                <div class="mb-4">
                    <label class="form-label-custom">Байдал</label>
                    <select class="form-control-custom">
                        <option>Нээлттэй</option>
                        <option>Хаалттай</option>
                    </select>
                </div>
 
                <button class="btn btn-glow w-100 py-3 fw-bold">
                    <i class="bi bi-check2-circle me-2"></i>Хадгалах
                </button>
            </form>
        </div>
    </div>
</div>
 
@endsection
 