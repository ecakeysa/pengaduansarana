@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow border-0">
            <div class="card-header bg-success text-white text-center fw-bold">DAFTAR AKUN</div>
            <div class="card-body">
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                        <small class="text-muted">Gunakan username tanpa spasi untuk login.</small>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Daftar Sebagai:</label>
                        <select name="role" class="form-select">
                            <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Daftar Sekarang</button>
                    <p class="text-center mt-3 small">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection