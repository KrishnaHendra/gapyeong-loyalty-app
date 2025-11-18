@extends('admin.template')

@section('title', 'Dashboard')

@section('content')
@php
$statCards = $statCards ?? [
[
'label' => 'Total Admin',
'value' => 0,
'hint' => 'Pengelola utama sistem',
'icon' => 'fe-shield',
'accent' => 'bg-primary',
],
[
'label' => 'Total Cashier',
'value' => 0,
'hint' => 'Tim operasional kasir',
'icon' => 'fe-briefcase',
'accent' => 'bg-teal',
],
[
'label' => 'Total Member',
'value' => 0,
'hint' => 'Pengunjung terdaftar',
'icon' => 'fe-users',
'accent' => 'bg-purple',
],
];

$memberPointStats = $memberPointStats ?? [
'circulating' => 0,
'earned_month' => 0,
'redeemed_month' => 0,
];

$recentPointHistory = collect($recentPointHistory ?? []);
$topMembers = collect($topMembers ?? []);
$quickActions = $quickActions ?? [
['icon' => 'fe-user-plus', 'label' => 'Kelola Pengguna', 'url' => route('admin.user')],
['icon' => 'fe-gift', 'label' => 'Atur Promo', 'url' => route('admin.promo')],
['icon' => 'fe-sliders', 'label' => 'Pengaturan Point', 'url' => route('admin.point')],
];
@endphp
<div class="container">
    <div class="az-content-body pd-0">
        <div class="card az-card-dashboard-one mg-b-0 bg-primary-gradient shadow-none border-0">
            <div class="card-body p-2">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between">
                    <div class="mg-b-0 mg-lg-b-0">
                        <span class="tx-12 tx-uppercase op-7">Dashboard</span>
                        <h5 class="tx-18 tx-lg-32 tx-semibold mg-b-10">Selamat datang kembali,
                            {{ auth()->user()->name ?? 'Admin' }}!
                        </h5>
                        <!-- <p class="mb-0 op-8">Ringkasan tim dan aktivitas point member Gapyeong Korean BBQ.</p> -->
                    </div>
                    <!-- <div class="d-flex flex-column align-items-lg-end">
                        <span class="tx-12 op-7">Tanggal</span>
                        <h6 class="tx-semibold mg-b-5">{{ now()->translatedFormat('l, d F Y') }}</h6>
                        <span class="tx-11 op-7">Zona waktu: {{ config('app.timezone', 'Asia/Jakarta') }}</span>
                    </div> -->
                </div>
            </div>
        </div>

        <div class="row row-xs">
            @foreach ($statCards as $card)
            <div class="col-6 col-lg-4 mg-b-15">
                <div class="card card-body border-0 shadow-sm h-100">
                    <div class="d-flex align-items-center justify-content-between mg-b-10">
                        <span class="badge {{ $card['accent'] ?? 'bg-primary' }} op-8">
                            <i class="{{ $card['icon'] ?? 'fe-circle' }}"></i>
                        </span>
                        <span class="tx-11 tx-color-03 text-right">{{ $card['hint'] }}</span>
                    </div>
                    <div>
                        <span class="tx-12 tx-color-03 d-block">{{ $card['label'] }}</span>
                        <h3 class="tx-26 tx-semibold mg-b-0">{{ $card['value'] }}</h3>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="row row-xs mg-t-10">
            <div class="col-lg-7 mg-b-15 mg-lg-b-0">
                <div class="card card-body border-0 shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-center mg-b-15">
                        <div>
                            <h6 class="tx-16 tx-semibold mg-b-5">Riwayat Point Member</h6>
                            <span class="tx-12 tx-color-03">Pantau aktivitas penambahan dan penukaran point terbaru.</span>
                        </div>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse ($recentPointHistory as $entry)
                        <div class="list-group-item px-0 d-flex align-items-start justify-content-between flex-wrap">
                            <div class="d-flex align-items-start">
                                <span class="avatar avatar-sm rounded-circle {{ $entry->direction === 'credit' ? 'bg-success-light tx-success' : 'bg-warning-light tx-warning' }} d-flex align-items-center justify-content-center mg-r-10">
                                    <i class="{{ $entry->direction === 'credit' ? 'fe-arrow-down-right' : 'fe-arrow-up-right' }}"></i>
                                </span>
                                <div>
                                    <h6 class="tx-14 tx-semibold mg-b-2">{{ $entry->label ?? 'Transaksi Point' }}</h6>
                                    <span class="tx-12 tx-color-03 d-block">{{ $entry->user->name ?? 'Member tidak diketahui' }}</span>
                                    @if (!empty($entry->notes))
                                    <span class="tx-12 tx-color-04 d-block">{{ $entry->notes }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <h6 class="tx-15 tx-semibold mg-b-0 {{ $entry->direction === 'credit' ? 'tx-success' : 'tx-warning' }}">
                                    {{ $entry->direction === 'credit' ? '+' : '-' }}{{ number_format($entry->points ?? abs($entry->net_points ?? 0), 0, ',', '.') }}
                                    pts
                                </h6>
                                <span class="tx-11 tx-color-03">{{ optional($entry->transacted_at)->diffForHumans() }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5">
                            <i class="fe-inbox tx-32 tx-color-03 d-block mg-b-10"></i>
                            <p class="tx-13 tx-color-03 mb-0">Belum ada transaksi point tercatat.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card card-body border-0 shadow-sm mg-b-15">
                    <div class="d-flex justify-content-between align-items-center mg-b-15">
                        <div>
                            <h6 class="tx-16 tx-semibold mg-b-5">Snapshot Point</h6>
                            <span class="tx-12 tx-color-03">Gambaran singkat pergerakan point member.</span>
                        </div>
                    </div>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="tx-12 tx-color-03 d-block">% Point Beredar</span>
                                <h5 class="tx-18 tx-semibold mb-0">{{ number_format($memberPointStats['circulating'] ?? 0, 0, ',', '.') }} pts</h5>
                            </div>
                            <span class="badge badge-light tx-12">Total saldo member</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="tx-12 tx-color-03 d-block">Point Masuk (bulan ini)</span>
                                <h5 class="tx-18 tx-semibold mb-0">{{ number_format($memberPointStats['earned_month'] ?? 0, 0, ',', '.') }} pts</h5>
                            </div>
                            <span class="badge bg-success op-8 tx-white">Credit</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="tx-12 tx-color-03 d-block">Point Keluar (bulan ini)</span>
                                <h5 class="tx-18 tx-semibold mb-0">{{ number_format($memberPointStats['redeemed_month'] ?? 0, 0, ',', '.') }} pts</h5>
                            </div>
                            <span class="badge bg-warning op-8 tx-white">Debit</span>
                        </div>
                    </div>
                </div>

                <div class="card card-body border-0 shadow-sm mg-b-15">
                    <div class="d-flex justify-content-between align-items-center mg-b-15">
                        <div>
                            <h6 class="tx-16 tx-semibold mg-b-5">Top Member</h6>
                            <span class="tx-12 tx-color-03">Member dengan point tertinggi saat ini.</span>
                        </div>
                    </div>
                    <ul class="list-unstyled mb-0">
                        @forelse ($topMembers as $member)
                        <li class="d-flex align-items-center justify-content-between mg-b-12">
                            <div>
                                <h6 class="tx-14 tx-semibold mg-b-2">{{ $member->name }}</h6>
                                <span class="tx-12 tx-color-03">{{ $member->email }}</span>
                            </div>
                            <span class="badge badge-light tx-13 tx-semibold">{{ number_format($member->point_balance ?? 0, 0, ',', '.') }} pts</span>
                        </li>
                        @empty
                        <li class="text-center py-3 tx-13 tx-color-03">Belum ada data member dengan point.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="card card-body border-0 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mg-b-15">
                        <div>
                            <h6 class="tx-16 tx-semibold mg-b-5">Quick Actions</h6>
                            <span class="tx-12 tx-color-03">Menu favorit untuk pekerjaan harian.</span>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        @foreach ($quickActions as $action)
                        <a href="{{ $action['url'] }}" class="btn btn-outline-secondary d-flex align-items-center justify-content-between">
                            <span><i class="{{ $action['icon'] }} mg-r-10"></i>{{ $action['label'] }}</span>
                            <i class="fe-arrow-right"></i>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div><!-- az-content-body -->
</div>
@endsection