@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="row">
    <div class="col-md-6">
        <h3>Edit User</h3>
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Name</label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>New Password (leave blank to keep current)</label>
                <input type="password"
                       name="password"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Confirm New Password</label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control">
            </div>

            <button class="btn btn-primary">Update User</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>
@endsection
