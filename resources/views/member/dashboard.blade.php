@extends('member.template')

@section('title', 'Dashboard')

@section('content')
@php
use Illuminate\Support\Str;

$member = $user ?? auth()->user();
$promo = $mainPromo ?? null;
$historyCollection = collect($pointHistory ?? []);

$statusMeta = [
'active' => ['label' => 'Sedang Berlangsung', 'class' => 'status-active'],
'upcoming' => ['label' => 'Segera Hadir', 'class' => 'status-upcoming'],
'expired' => ['label' => 'Berakhir', 'class' => 'status-expired'],
];

$promoPeriod = null;
if ($promo) {
if ($promo->start_at && $promo->end_at) {
$promoPeriod = $promo->start_at->format('d M Y') . ' - ' . $promo->end_at->format('d M Y');
} elseif ($promo->start_at) {
$promoPeriod = 'Mulai ' . $promo->start_at->format('d M Y');
} elseif ($promo->end_at) {
$promoPeriod = 'Berlaku hingga ' . $promo->end_at->format('d M Y');
} else {
$promoPeriod = 'Berlaku hingga pemberitahuan selanjutnya';
}
}

$memberId = $member ? ('#' . str_pad($member->id, 5, '0', STR_PAD_LEFT)) : null;
$points = number_format((int) ($totalPoints ?? 0));
@endphp

<style>
    .member-dashboard {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .dashboard-hero {
        border-radius: 24px;
        background: linear-gradient(135deg, #f43b47 0%, #453a94 100%);
        color: #fff;
        padding: 26px;
        box-shadow: 0 20px 40px rgba(69, 58, 148, 0.25);
    }

    .hero-top {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .hero-greeting span {
        font-size: 13px;
        letter-spacing: .08em;
        text-transform: uppercase;
        opacity: .8;
    }

    .hero-greeting h2 {
        font-size: 26px;
        font-weight: 700;
        line-height: 1.3;
        margin: 6px 0;
    }

    .hero-greeting p {
        margin: 0;
        font-size: 14px;
        line-height: 1.7;
        opacity: .9;
    }

    .hero-actions {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .hero-actions .btn {
        border-radius: 999px;
        padding: 10px 18px;
        font-weight: 600;
        font-size: 14px;
    }

    .hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 18px;
    }

    .hero-meta-item {
        padding: 10px 14px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.14);
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 120px;
    }

    .hero-meta-item span {
        font-size: 12px;
        letter-spacing: .08em;
        text-transform: uppercase;
        opacity: .7;
    }

    .hero-meta-item strong {
        font-size: 16px;
        font-weight: 700;
    }

    .promo-highlight {
        position: relative;
        border-radius: 24px;
        background: linear-gradient(135deg, rgba(244, 59, 71, 0.08) 0%, rgba(69, 58, 148, 0.10) 100%);
        padding: 26px;
        overflow: hidden;
        border: 1px solid rgba(69, 58, 148, 0.12);
    }

    .promo-highlight::after {
        content: '';
        position: absolute;
        inset: auto -40px -60px auto;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(69, 58, 148, 0.12);
        filter: blur(0);
        z-index: 0;
    }

    .promo-labels {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: nowrap;
        white-space: nowrap;
    }

    .promo-flag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .08em;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(69, 58, 148, 0.18);
        color: #453a94;
        text-transform: uppercase;
    }

    .promo-status-label {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .06em;
        text-transform: uppercase;
        margin-left: 8px;
    }

    .promo-status-label.status-active {
        background: rgba(46, 213, 115, 0.18);
        color: #1e824c;
    }

    .promo-status-label.status-upcoming {
        background: rgba(255, 211, 105, 0.22);
        color: #c08000;
    }

    .promo-status-label.status-expired {
        background: rgba(206, 214, 238, 0.35);
        color: #5a6689;
    }

    .promo-title {
        position: relative;
        z-index: 1;
        font-size: 24px;
        font-weight: 700;
        margin-top: 18px;
        margin-bottom: 12px;
        color: #1b2838;
    }

    .promo-description {
        position: relative;
        z-index: 1;
        margin: 0;
        font-size: 14px;
        line-height: 1.7;
        color: #4d5d72;
    }

    .promo-meta {
        position: relative;
        z-index: 1;
        margin-top: 20px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .promo-meta span {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #7c8ba1;
    }

    .promo-meta strong {
        font-size: 15px;
        color: #223049;
    }

    .points-card {
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 18px 42px rgba(15, 23, 42, 0.08);
        padding: 26px;
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .points-card h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1b2838;
        margin: 0;
    }

    .points-value {
        font-size: 42px;
        font-weight: 700;
        color: #453a94;
        line-height: 1;
    }

    .points-footnote {
        font-size: 12px;
        color: #64748b;
    }

    .history-card {
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        padding: 22px;
    }

    .history-card h4 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #1b2838;
    }

    .history-subtitle {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 18px;
    }

    .history-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin: 0;
    }

    .history-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 12px 0;
        border-bottom: 1px solid rgba(148, 163, 184, 0.2);
    }

    .history-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .history-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .history-title {
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
    }

    .history-date,
    .history-note {
        font-size: 12px;
        color: #64748b;
    }

    .history-points {
        font-size: 18px;
        font-weight: 700;
        min-width: 80px;
        text-align: right;
    }

    .history-empty {
        border-radius: 18px;
        background: rgba(69, 58, 148, 0.06);
        padding: 24px;
        text-align: center;
        color: #475569;
        font-size: 14px;
    }

    @media (min-width: 768px) {
        .dashboard-hero {
            padding: 34px 40px;
        }

        .hero-top {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }

        .hero-actions {
            flex-direction: row;
        }

        .hero-actions .btn {
            min-width: 160px;
        }

        .member-dashboard {
            gap: 28px;
        }

        .promo-highlight {
            padding: 32px;
        }

        .points-card {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }

        .points-meta {
            display: flex;
            flex-direction: column;
            gap: 6px;
            text-align: right;
        }
    }

    @media (max-width: 575.98px) {

        .promo-flag,
        .promo-status-label {
            font-size: 11px;
            padding: 4px 10px;
        }

        .promo-labels {
            gap: 6px;
        }
    }

    @media (min-width: 992px) {
        .member-dashboard {
            flex-direction: row;
            flex-wrap: wrap;
        }

        .dashboard-left,
        .dashboard-right {
            flex: 1 1 100%;
        }

        .dashboard-left>* {
            margin-bottom: 24px;
        }

        .dashboard-right {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }

        .points-card,
        .history-card {
            grid-column: span 2;
        }
    }
</style>

<div class="container">
    <div class="az-content-body pd-20 pd-md-30 mg-t-20 mg-md-t-40" style="margin-bottom: 75px;;">
        <div class="member-dashboard">
            <div class="dashboard-left">
                <section class="dashboard-hero">
                    <div class="hero-top">
                        <div class="hero-greeting">
                            <span>Member Gapyeong</span>
                            <h2>Halo{{ $member ? ', ' . Str::words($member->name, 2, '') : '' }}!</h2>
                            <p>Terima kasih sudah menjadi bagian dari keluarga Gapyeong Korean BBQ. Nikmati promo eksklusif dan kumpulkan poin sebanyak mungkin.</p>
                        </div>
                        <div class="hero-actions">
                            <a href="{{ route('member.barcode') }}" class="btn btn-light tx-semibold text-primary" style="background: #fff; color: #453a94;">
                                <i class="fas fa-qrcode mg-r-5"></i> Lihat QR Code
                            </a>
                            <a href="{{ route('member.promo') }}" class="btn btn-outline-light tx-semibold" style="border-color: rgba(255,255,255,0.5); color: #fff;">
                                <i class="typcn typcn-gift mg-r-5"></i> Cek Semua Promo
                            </a>
                        </div>
                    </div>
                    <div class="hero-meta">
                        @if ($memberId)
                        <div class="hero-meta-item">
                            <span>ID Member</span>
                            <strong>{{ $memberId }}</strong>
                        </div>
                        @endif
                        <div class="hero-meta-item">
                            <span>Total Poin</span>
                            <strong>{{ $points }}</strong>
                        </div>
                        <!-- <div class="hero-meta-item">
                            <span>Terakhir Masuk</span>
                            <strong>{{ optional($member->updated_at)->diffForHumans() }}</strong>
                        </div> -->
                    </div>
                </section>

                @if ($promo)
                @php
                $statusKey = $promo->status;
                $statusLabel = $statusMeta[$statusKey]['label'] ?? null;
                $statusClass = $statusMeta[$statusKey]['class'] ?? null;
                $promoImage = $promo->image ? asset('storage/' . $promo->image) : null;
                @endphp
                <section class="promo-highlight" style="margin-top: 10px; margin-bottom: 10px;">
                    <div class="promo-labels">
                        <span class="promo-flag">Promo Utama</span>
                        @if ($statusLabel)
                        <span class="promo-status-label {{ $statusClass }}">{{ $statusLabel }}</span>
                        @endif
                    </div>
                    <h3 class="promo-title">{{ $promo->title }}</h3>
                    @if ($promo->description)
                    <p class="promo-description">{{ Str::limit($promo->description, 160) }}</p>
                    @endif
                    <div class="promo-meta">
                        @if ($promoPeriod)
                        <div>
                            <span>Periode Promo</span>
                            <strong>{{ $promoPeriod }}</strong>
                        </div>
                        @endif
                        <div>
                            <span>Lihat Detail</span>
                            <strong><a href="{{ route('member.promo') }}" class="text-primary">Buka halaman promo</a></strong>
                        </div>
                    </div>
                    @if ($promoImage)
                    <img src="{{ $promoImage }}" alt="{{ $promo->title }}" style="position: absolute; right: -30px; bottom: -30px; width: 220px; max-width: 55%; border-radius: 18px; box-shadow: 0 18px 40px rgba(32, 33, 71, 0.25);">
                    @endif
                </section>
                @endif

                <section class="history-card">
                    <h4>Riwayat Poin</h4>
                    <p class="history-subtitle">Pantau pergerakan poin terbaru Anda.</p>

                    @if ($historyCollection->isEmpty())
                    <div class="history-empty">
                        Belum ada transaksi poin. Lakukan pembelian atau tukarkan poin untuk melihat riwayat di sini.
                    </div>
                    @else
                    <div class="history-list">
                        @foreach ($historyCollection as $transaction)
                        @php
                        $signedPoints = $transaction->signed_points ?? $transaction->net_points ?? 0;
                        $isCredit = $transaction->is_credit ?? ($signedPoints >= 0);
                        $displayPoints = ($isCredit ? '+' : '-') . number_format(abs($signedPoints));
                        $timestamp = optional($transaction->transacted_at)->format('d M Y, H:i');
                        @endphp
                        <div class="history-item">
                            <div class="history-info">
                                <span class="history-title">{{ $transaction->label ?? 'Transaksi Poin' }}</span>
                                @if ($timestamp)
                                <span class="history-date">{{ $timestamp }}</span>
                                @endif
                                @if (!empty($transaction->notes))
                                <span class="history-note">{{ $transaction->notes }}</span>
                                @endif
                            </div>
                            <div class="history-points {{ $isCredit ? 'text-success' : 'text-danger' }}">{{ $displayPoints }}</div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </section>
            </div>

            <div class="dashboard-right">
                <section class="points-card">
                    <div>
                        <span class="badge badge-pill" style="background: rgba(69, 58, 148, 0.12); color: #453a94; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; padding: 6px 14px;">Total Poin</span>
                        <h3>Poin Loyalty Kamu</h3>
                    </div>
                    <div class="points-meta">
                        <div class="points-value">{{ $points }}</div>
                        <p class="points-footnote">Gunakan poin untuk dapatkan reward eksklusif di outlet Gapyeong Korean BBQ.</p>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection