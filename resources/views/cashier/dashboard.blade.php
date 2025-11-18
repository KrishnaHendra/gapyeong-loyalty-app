@extends('cashier.template')

@section('title', 'Dashboard')

@section('content')
@php
/** @var \App\Models\User $cashier */
$cashier = $cashier ?? auth()->user();
$todayHandledCount = $todayHandledCount ?? 0;
$todayNetPoints = $todayNetPoints ?? 0;
$handledTransactions = $handledTransactions ?? collect();
@endphp

<style>
    .cashier-dashboard .transaction-icon {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cashier-dashboard .transaction-icon-credit {
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
    }

    .cashier-dashboard .transaction-icon-debit {
        background: rgba(239, 68, 68, 0.12);
        color: #ef4444;
    }
</style>

<div class="container pd-0 pd-md-30 cashier-dashboard" data-flash-message="{{ session('status') ? e(session('status')) : '' }}">
    <div class="az-content-body pd-20 pd-md-30" style="margin-bottom: 75px;">
        <div class="card bd-0 shadow-sm mb-3" style="border-radius: 24px; background: linear-gradient(135deg, #111827 0%, #1f2937 100%);">
            <div class="card-body pd-20 pd-md-30 text-white">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <span class="d-inline-flex align-items-center tx-12 text-uppercase tx-spacing-2 op-7">Selamat datang kembali</span>
                        <h3 class="tx-semibold tx-26 tx-md-32 mb-2">{{ $cashier->name }}</h3>
                        <!-- <p class="mb-0 tx-14 tx-md-16 op-75">Siap membantu pelanggan menambah atau menggunakan poin mereka hari ini.</p> -->
                    </div>
                    <div class="text-md-right">
                        <div class="tx-14 tx-spacing-1 op-75">Tanggal</div>
                        <div class="tx-22 tx-semibold" id="js-current-date">-</div>
                        <div class="tx-12 mt-1 text-uppercase tx-spacing-2 op-50">Waktu saat ini</div>
                        <div class="tx-18 tx-semibold" id="js-current-time">-</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-sm">
            <div class="col-6 col-md-4 mb-3">
                <div class="card bd-0 shadow-sm" style="border-radius: 20px;">
                    <div class="card-body pd-15 pd-md-20 d-flex flex-column align-items-start">
                        <span class="badge badge-light text-uppercase tx-10 tx-spacing-2 mb-2">Transaksi Hari Ini</span>
                        <h4 class="tx-24 tx-semibold mb-0">{{ $todayHandledCount }}</h4>
                        <span class="tx-12 tx-color-03">Total member yang sudah kamu bantu</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 mb-3">
                <div class="card bd-0 shadow-sm" style="border-radius: 20px;">
                    <div class="card-body pd-15 pd-md-20 d-flex flex-column align-items-start">
                        <span class="badge badge-light text-uppercase tx-10 tx-spacing-2 mb-2">Net Poin Hari Ini</span>
                        @php
                        $netClass = $todayNetPoints >= 0 ? 'text-success' : 'text-danger';
                        $netPrefix = $todayNetPoints > 0 ? '+' : '';
                        @endphp
                        <h4 class="tx-24 tx-semibold mb-0 {{ $netClass }}">{{ $netPrefix }}{{ number_format($todayNetPoints, 0, ',', '.') }}</h4>
                        <span class="tx-12 tx-color-03">Perubahan poin dari transaksi kasir</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4 mb-3">
                <a href="{{ route('cashier.scan') }}" class="card bd-0 shadow" style="border-radius: 20px; background: linear-gradient(135deg, #f97316 0%, #ef4444 100%); text-decoration: none;">
                    <div class="card-body pd-20 d-flex align-items-center justify-content-between text-white">
                        <div>
                            <span class="badge badge-warning text-dark tx-10 tx-spacing-2 mb-2">Aksi Utama</span>
                            <h4 class="tx-semibold mb-1 tx-22">Scan Barcode Member</h4>
                            <p class="mb-0 tx-12 op-70">Mulai transaksi penambahan atau pengurangan poin</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 18px; background: rgba(255,255,255,0.15);">
                            <i class="typcn typcn-device-mobile tx-28"></i>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="card bd-0 shadow-sm" style="border-radius: 24px;">
            <div class="card-header pd-20 pd-md-25 d-flex align-items-center justify-content-between flex-wrap">
                <div>
                    <h5 class="tx-semibold mb-1">Riwayat Poin yang Kamu Tangani</h5>
                    <p class="tx-13 tx-color-03 mb-0">Update terbaru dari transaksi penambahan/pengurangan poin oleh kasir ini.</p>
                </div>
                <a href="{{ route('cashier.scan') }}" class="btn btn-sm btn-outline-primary rounded-pill mt-3 mt-md-0">Transaksi Baru</a>
            </div>
            <div class="card-body pd-0">
                @if($handledTransactions->isEmpty())
                <div class="pd-25 text-center tx-13 tx-color-03">
                    Belum ada riwayat transaksi poin yang kamu tangani. Mulai dengan menekan tombol <strong>Scan Barcode Member</strong>.
                </div>
                @else
                <ul class="list-group list-group-flush">
                    @foreach($handledTransactions as $transaction)
                    @php
                    $isCredit = $transaction->direction === 'credit';
                    $pointsLabel = ($isCredit ? '+' : '-') . number_format($transaction->points, 0, ',', '.');
                    $badgeClass = $isCredit ? 'badge-success' : 'badge-danger';
                    $timeLabel = optional($transaction->transacted_at)->diffForHumans();
                    $iconClass = $isCredit ? 'transaction-icon transaction-icon-credit' : 'transaction-icon transaction-icon-debit';
                    @endphp
                    <li class="list-group-item pd-15 pd-md-20 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="{{ $iconClass }} mr-3">
                                <i class="typcn {{ $isCredit ? 'typcn-arrow-up' : 'typcn-arrow-down' }} tx-20"></i>
                            </div>
                            <div>
                                <h6 class="tx-semibold mb-1">{{ $transaction->user->name ?? 'Member #' . str_pad($transaction->user_id, 5, '0', STR_PAD_LEFT) }}</h6>
                                <div class="tx-12 tx-color-03">{{ $transaction->label ?? ($isCredit ? 'Penambahan poin' : 'Pengurangan poin') }}</div>
                                <div class="tx-11 tx-color-04 mt-1">{{ $timeLabel }}</div>
                            </div>
                        </div>
                        <span class="badge {{ $badgeClass }} tx-13 tx-semibold rounded-pill">{{ $pointsLabel }} pts</span>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function() {
        const dateElement = document.getElementById('js-current-date');
        const timeElement = document.getElementById('js-current-time');

        function updateClock() {
            const now = new Date();
            const optionsDate = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            const optionsTime = {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };

            if (dateElement) {
                dateElement.textContent = now.toLocaleDateString('id-ID', optionsDate);
            }

            if (timeElement) {
                timeElement.textContent = now.toLocaleTimeString('id-ID', optionsTime);
            }
        }

        updateClock();
        setInterval(updateClock, 1000);

        var dashboardRoot = document.querySelector('.cashier-dashboard');
        var flashMessage = dashboardRoot ? dashboardRoot.getAttribute('data-flash-message') : '';

        if (flashMessage) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: flashMessage,
                confirmButtonColor: '#1f2937'
            });
        }
    })();
</script>
@endsection