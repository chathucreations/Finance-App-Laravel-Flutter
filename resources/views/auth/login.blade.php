@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <h3 class="mb-3">Login</h3>
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password"
                       name="password"
                       class="form-control" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox"
                       name="remember"
                       id="remember"
                       class="form-check-input">
                <label for="remember" class="form-check-label">Remember me</label>
            </div>
            <button class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>
@endsection
