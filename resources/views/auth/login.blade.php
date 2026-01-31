@extends('layouts.guest_master')

@section('title', 'Login Administrator')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5 col-lg-4">
        
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <h4 class="fw-bold text-primary">Admin Login</h4>
                    <p class="text-muted small">Masuk untuk mengelola request meeting</p>
                </div>

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary fw-bold">Masuk Sistem</button>
                    </div>

                </form>
            </div>
            <div class="card-footer bg-light text-center py-3">
                <small class="text-muted">Kembali ke <a href="{{ route('home') }}">Halaman Depan</a></small>
            </div>
        </div>

    </div>
</div>
@endsection