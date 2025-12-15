@extends('layouts.app')

@section('title', 'Add User')

@section('content')
<div class="row">
    <div class="col-md-6">
        <h3>Add User</h3>
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Name</label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       class="form-control" required>
            </div>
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
            <div class="mb-3">
                <label>Confirm Password</label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control" required>
            </div>
            <button class="btn btn-primary">Create User</button>
        </form>
    </div>
</div>
@endsection
