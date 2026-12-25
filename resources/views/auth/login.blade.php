@extends('layouts.app')

@section('content')
    <div class="card card-body mx-auto" style="max-width: 400px">
        <h3 class="mb-3">Login</h3>

        @error('email')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label class="form-label">Email</label>
            <input class="form-control mb-3" type="email" name="email" value="{{ old('email') }}" required>

            <label class="form-label">Password</label>
            <input class="form-control mb-3" type="password" name="password" required>

            <button class="btn btn-primary w-100">Login</button>
        </form>
    </div>
@endsection