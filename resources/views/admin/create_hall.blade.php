@extends('layouts.app')

@section('content')

<h3 class="mb-4">➕ Шинэ заал нэмэх</h3>

<div class="card p-4 shadow-sm">

    <form>

        <div class="mb-3">
            <label class="form-label">Заалын нэр</label>
            <input type="text" class="form-control" placeholder="Жишээ: Hall A">
        </div>

        <div class="mb-3">
            <label class="form-label">Багтаамж</label>
            <input type="number" class="form-control" placeholder="Жишээ: 50">
        </div>

        <button class="btn btn-primary w-100">
            Хадгалах
        </button>

    </form>

</div>

@endsection