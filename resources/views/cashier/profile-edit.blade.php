@extends('cashier.template')

@section('title', 'Edit Profile')

@section('content')
@php
$user = auth()->user();
@endphp

<div class="container">
    <div class="az-content-body pd-0 pd-md-30 mg-t-20 mg-md-t-40">
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between mg-b-25">
            <div class="d-flex align-items-center mg-b-15 mg-sm-b-0">
                <a href="{{ route('cashier.profile') }}" class="btn btn-icon btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="typcn typcn-arrow-left"></i>
                </a>
                <div class="mg-l-15">
                    <h5 class="mg-b-5 tx-semibold">Edit Profil</h5>
                    <p class="tx-13 tx-color-03 mg-b-0">Perbarui informasi akun Anda agar tetap akurat.</p>
                </div>
            </div>
        </div>

        <div class="card bd-0 shadow-sm" style="border-radius: 24px;">
            <div class="card-body pd-25 pd-md-35">
                @if ($errors->any())
                <div class="alert alert-danger rounded-20">
                    <strong>Periksa kembali:</strong>
                    <ul class="mg-b-0 mg-t-10 pd-l-15">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('cashier.profile.update') }}" method="POST" class="d-flex flex-column">
                    @csrf

                    <div class="form-group">
                        <label class="tx-semibold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control form-control-lg" value="{{ old('name', $user->name) }}" placeholder="Masukkan nama" required>
                    </div>

                    <div class="form-group">
                        <label class="tx-semibold">Alamat Email</label>
                        <input type="email" name="email" class="form-control form-control-lg" value="{{ old('email', $user->email) }}" placeholder="Masukkan email" required>
                    </div>

                    <div class="form-group">
                        <label class="tx-semibold">Nomor Telepon</label>
                        <input type="tel" name="phone_number" class="form-control form-control-lg" value="{{ old('phone_number', $user->phone_number) }}" placeholder="08xxxxxxxxxx">
                    </div>

                    <div class="form-group">
                        <label class="tx-semibold">Tanggal Lahir</label>
                        <input type="date" name="date_of_birth" class="form-control form-control-lg" value="{{ old('date_of_birth', optional($user->date_of_birth)->format('Y-m-d')) }}">
                    </div>

                    <div class="mg-y-20">
                        <h6 class="tx-semibold mg-b-5">Keamanan Akun</h6>
                        <p class="tx-12 tx-color-03 mg-b-0">Kosongkan jika tidak ingin mengganti kata sandi.</p>
                    </div>

                    <div class="form-group">
                        <label class="tx-semibold">Kata Sandi Baru</label>
                        <input type="password" name="password" class="form-control form-control-lg" placeholder="Minimal 8 karakter">
                    </div>

                    <div class="form-group">
                        <label class="tx-semibold">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" class="form-control form-control-lg" placeholder="Ulangi kata sandi baru">
                    </div>

                    <div class="d-flex flex-column flex-sm-row mg-t-10">
                        <button type="submit" class="btn btn-primary btn-block btn-lg rounded-pill mg-b-10 mg-sm-b-0 mg-sm-r-10">Simpan Perubahan</button>
                        <a href="{{ route('cashier.profile') }}" class="btn btn-outline-secondary btn-block btn-lg rounded-pill">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection