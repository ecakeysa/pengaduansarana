@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white text-center fw-bold">LOGIN</div>
            <div class="card-body">
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="{{ old('username') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                    <p class="text-center mt-3 small">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection