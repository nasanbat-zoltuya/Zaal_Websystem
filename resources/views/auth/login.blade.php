@extends('layouts.app')

@section('content')

<div class="auth-container">

    <!-- SWITCH -->
    <div class="d-flex justify-content-center mb-4">
        <div class="bg-light rounded-pill p-1 d-flex">
            <a href="/login" class="btn btn-primary px-4">Login</a>
            <a href="/register" class="btn btn-light px-4">Register</a>
        </div>
    </div>

    <!-- CARD -->
    <div class="card p-4 text-center">

        <h3 class="mb-3">Login</h3>

        <form method="POST" action="/login">
            @csrf

            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

            <button class="btn btn-primary w-100">
                Sign In
            </button>
        </form>

    </div>

</div>

@endsection