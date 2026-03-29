@extends('layouts.app')

@section('content')

<div class="auth-container">

    <!-- SWITCH -->
    <div class="d-flex justify-content-center mb-4">
        <div class="bg-light rounded-pill p-1 d-flex">
            <a href="/login" class="btn btn-light px-4">Login</a>
            <a href="/register" class="btn btn-primary px-4">Register</a>
        </div>
    </div>

    <!-- CARD -->
    <div class="card p-4 text-center">

        <div class="mb-3">
            <i class="bi bi-person-plus-fill fs-1 text-primary"></i>
        </div>

        <h3>Create Account</h3>
        <p class="text-muted">Enter your details to create a new account</p>

        <form method="POST" action="/register">
            @csrf

            <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>

            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

            <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Confirm Password" required>

            <div class="form-check text-start mb-3">
                <input class="form-check-input" type="checkbox" required>
                <label class="form-check-label">
                    I agree to <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                </label>
            </div>

            <button class="btn btn-primary w-100">
                Create Account
            </button>

        </form>

    </div>

</div>

@endsection