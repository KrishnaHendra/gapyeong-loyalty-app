@extends('cashier.template')

@section('title', 'Profile')

@section('content')
@php
$user = auth()->user();
$avatar = asset('assets/master/img/faces/default.png');
$roleLabels = [
1 => 'Admin',
2 => 'Cashier',
3 => 'Member',
];
$roleName = $roleLabels[$user->role_id] ?? 'Tidak ada peran';
@endphp

<div class="container">
    <div class="az-content-body pd-0 pd-md-30 mg-t-20 mg-md-t-40">
        @if (session('status'))
        <div class="alert alert-success rounded-20 d-flex align-items-center justify-content-between">
            <span>{{ session('status') }}</span>
            <a href="{{ route('cashier.profile.edit') }}" class="btn btn-sm btn-outline-success rounded-pill">Edit lagi</a>
        </div>
        @endif

        <div class="card bd-0 shadow-none" style="border-radius: 24px; background: linear-gradient(135deg, #f43b47 0%, #453a94 100%);">
            <div class="card-body d-flex flex-column flex-md-row align-items-center text-center text-md-left tx-white pd-25 pd-md-40">
                <div class="mg-b-20 mg-md-b-0 mg-md-r-30 d-flex align-items-center justify-content-center" style="width: 108px; height: 108px; border-radius: 30px; background: rgba(255, 255, 255, 0.12);">
                    <img src="{{ $avatar }}" alt="Avatar" class="rounded-circle" style="width: 84px; height: 84px; object-fit: cover;">
                </div>
                <div class="flex-grow-1">
                    <h4 class="tx-semibold mg-b-5">{{ $user->name }}</h4>
                    <p class="op-75 mg-b-15">{{ $user->email }}</p>
                    <div class="d-flex flex-wrap justify-content-center justify-content-md-start">
                        <span class="badge badge-pill badge-light tx-bold tx-13 text-uppercase mg-r-10 mg-b-10">{{ $roleName }}</span>
                        <span class="badge badge-pill mg-b-10" style="background: rgba(255, 255, 255, 0.15); color: #fff;">
                            Terdaftar sejak {{ optional($user->created_at)->format('d M Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-sm mg-t-25">
            <div class="col-12">
                <div class="card card-dashboard-five bd-0 shadow-sm" style="border-radius: 20px;">
                    <div class="card-body pd-25 pd-sm-30">
                        <h6 class="tx-16 tx-semibold mg-b-20">Informasi Pribadi</h6>
                        <ul class="list-unstyled mg-b-0">
                            <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mg-b-20">
                                <div class="tx-12 text-uppercase tx-spacing-1 tx-color-03">Nama Lengkap</div>
                                <div class="tx-16 tx-semibold mg-t-5 mg-sm-t-0 text-sm-right">{{ $user->name }}</div>
                            </li>
                            <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mg-b-20">
                                <div class="tx-12 text-uppercase tx-spacing-1 tx-color-03">Email</div>
                                <div class="tx-16 tx-semibold mg-t-5 mg-sm-t-0 text-sm-right">{{ $user->email }}</div>
                            </li>
                            <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mg-b-20">
                                <div class="tx-12 text-uppercase tx-spacing-1 tx-color-03">Nomor Telepon</div>
                                <div class="tx-16 tx-semibold mg-t-5 mg-sm-t-0 text-sm-right">{{ $user->phone_number ?? '-' }}</div>
                            </li>
                            <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mg-b-20">
                                <div class="tx-12 text-uppercase tx-spacing-1 tx-color-03">Tanggal Lahir</div>
                                <div class="tx-16 tx-semibold mg-t-5 mg-sm-t-0 text-sm-right">{{ optional($user->date_of_birth)->format('d M Y') ?? '-' }}</div>
                            </li>
                            <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mg-b-20">
                                <div class="tx-12 text-uppercase tx-spacing-1 tx-color-03">Peran</div>
                                <div class="tx-16 tx-semibold mg-t-5 mg-sm-t-0 text-sm-right">{{ $roleName }}</div>
                            </li>
                            <li class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center">
                                <div class="tx-12 text-uppercase tx-spacing-1 tx-color-03">Terakhir Diperbarui</div>
                                <div class="tx-16 tx-semibold mg-t-5 mg-sm-t-0 text-sm-right">{{ optional($user->updated_at)->format('d M Y, H:i') }}</div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-12 mg-t-20">
                <div class="card bd-0 shadow-sm" style="border-radius: 20px;">
                    <div class="card-body pd-25 pd-sm-30">
                        <h6 class="tx-16 tx-semibold mg-b-15">Status Akun</h6>
                        <p class="tx-13 tx-color-03 mg-b-20">Pantau ringkasan aktivitas akun Anda untuk memastikan informasi selalu up-to-date.</p>

                        <div class="row row-sm">
                            <div class="col-6 col-md-3 mg-b-20">
                                <div class="d-flex flex-column align-items-start">
                                    <span class="tx-12 tx-spacing-1 text-uppercase tx-color-03">Email Terverifikasi</span>
                                    <span class="tx-18 tx-semibold mg-t-5">{{ $user->email_verified_at ? 'Ya' : 'Belum' }}</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 mg-b-20">
                                <div class="d-flex flex-column align-items-start">
                                    <span class="tx-12 tx-spacing-1 text-uppercase tx-color-03">ID Pengguna</span>
                                    <span class="tx-18 tx-semibold mg-t-5">#{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 mg-b-20">
                                <div class="d-flex flex-column align-items-start">
                                    <span class="tx-12 tx-spacing-1 text-uppercase tx-color-03">Terdaftar</span>
                                    <span class="tx-18 tx-semibold mg-t-5">{{ optional($user->created_at)->format('d M Y') }}</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3 mg-b-20">
                                <div class="d-flex flex-column align-items-start">
                                    <span class="tx-12 tx-spacing-1 text-uppercase tx-color-03">Aktivitas</span>
                                    <span class="tx-18 tx-semibold mg-t-5">{{ optional($user->updated_at)->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center mg-t-10">
                            @if (Route::has('cashier.profile.edit'))
                            <a href="{{ route('cashier.profile.edit') }}" class="btn btn-primary btn-block btn-sm rounded-pill mg-b-10 mg-sm-b-0 mg-sm-r-10">Perbarui Profil</a>
                            @endif
                            <a href="{{ url('logout') }}" class="btn btn-outline-secondary btn-block btn-sm rounded-pill">Keluar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection