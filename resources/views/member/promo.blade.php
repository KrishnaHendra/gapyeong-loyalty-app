@extends('member.template')

@section('title', 'Promo')

@section('content')
@php
use Illuminate\Support\Str;

$otherPromoCollection = $otherPromos instanceof \Illuminate\Support\Collection ? $otherPromos : collect($otherPromos ?? []);
$currentMainPromo = $mainPromo ?? null;
$hasPromos = $currentMainPromo !== null || $otherPromoCollection->isNotEmpty();

$statusMeta = [
'active' => ['label' => 'Sedang Berlangsung'],
'upcoming' => ['label' => 'Segera Hadir'],
'expired' => ['label' => 'Berakhir'],
];
@endphp

<style>
    .promo-header {
        margin-bottom: 24px;
    }

    .promo-pill {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        background: #f3f4ff;
        color: #5a4dd7;
    }

    .page-promo-title {
        font-size: 28px;
        font-weight: 700;
        line-height: 1.3;
        color: #1b2838;
        margin-top: 14px;
        margin-bottom: 6px;
    }

    .promo-subtitle {
        color: #6c757d;
        font-size: 14px;
        line-height: 1.6;
        margin: 0;
    }

    .main-promo-card {
        position: relative;
        border-radius: 26px;
        background: linear-gradient(135deg, #f43b47 0%, #453a94 100%);
        color: #fff;
        padding: 30px;
        box-shadow: 0 18px 42px rgba(69, 58, 148, 0.28);
        overflow: hidden;
    }

    .main-promo-top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .promo-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        letter-spacing: .08em;
        text-transform: uppercase;
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
        font-weight: 600;
    }

    .promo-status {
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .06em;
        text-transform: uppercase;
        background: rgba(255, 255, 255, 0.25);
        color: #fff;
    }

    .promo-status.status-active {
        background: rgba(15, 219, 171, 0.32);
        color: #d6fff5;
    }

    .promo-status.status-upcoming {
        background: rgba(255, 214, 122, 0.35);
        color: #fff0d0;
    }

    .promo-status.status-expired {
        background: rgba(206, 214, 238, 0.35);
        color: #eef2ff;
    }

    .main-promo-title {
        font-size: 26px;
        font-weight: 700;
        line-height: 1.35;
        margin-top: 18px;
        margin-bottom: 12px;
        max-width: 400px;
    }

    .main-promo-description {
        font-size: 15px;
        line-height: 1.7;
        margin: 0;
        max-width: 420px;
        opacity: .95;
    }

    .main-promo-meta {
        margin-top: 26px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .meta-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .meta-label {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .08em;
        opacity: .72;
    }

    .meta-value {
        font-size: 15px;
        font-weight: 600;
    }

    .main-promo-illustration {
        position: absolute;
        right: -36px;
        bottom: -36px;
        width: 240px;
        max-width: 58%;
        object-fit: cover;
        opacity: 0.9;
        transform: rotate(-4deg);
        filter: drop-shadow(0 16px 30px rgba(37, 13, 88, 0.4));
    }

    .promo-list-section {
        margin-top: 34px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .section-heading h4 {
        font-size: 18px;
        font-weight: 700;
        color: #212d40;
        margin: 0;
    }

    .section-count {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #6c757d;
    }

    .promo-list {
        display: flex;
        flex-direction: column;
        gap: 18px;
        margin-top: 18px;
    }

    .promo-card {
        display: flex;
        gap: 16px;
        background: #fff;
        border-radius: 20px;
        padding: 18px;
        border: 1px solid rgba(232, 235, 250, 0.8);
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.08);
    }

    .promo-thumb {
        width: 76px;
        height: 76px;
        border-radius: 18px;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(94, 84, 244, 0.18), rgba(244, 59, 71, 0.22));
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .promo-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .promo-thumb i {
        font-size: 26px;
        color: #6254ff;
    }

    .promo-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .promo-info-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }

    .promo-item-title {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #1b2838;
        flex: 1;
    }

    .promo-status-badge {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .06em;
        padding: 5px 10px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .promo-status-badge.status-active {
        background: #e5fbf3;
        color: #0f9b68;
    }

    .promo-status-badge.status-upcoming {
        background: #fff4d6;
        color: #ce7a05;
    }

    .promo-status-badge.status-expired {
        background: #eef0f8;
        color: #64748b;
    }

    .promo-desc {
        margin: 0;
        font-size: 14px;
        line-height: 1.6;
        color: #5b6475;
    }

    .promo-meta {
        display: flex;
        flex-direction: column;
        gap: 6px;
        font-size: 13px;
        color: #4b5265;
    }

    .empty-state {
        border-radius: 20px;
        border: 1px dashed rgba(94, 84, 244, 0.35);
        padding: 30px;
        text-align: center;
        background: #f8f9ff;
        color: #4a4f63;
        margin-top: 26px;
    }

    .empty-state strong {
        display: block;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    @media (min-width: 768px) {
        .page-promo-title {
            font-size: 32px;
        }

        .main-promo-card {
            padding: 40px;
        }

        .main-promo-title {
            font-size: 32px;
        }

        .promo-card {
            padding: 22px;
        }
    }
</style>

<div class="container">
    <div class="az-content-body pd-md-30 mg-t-20 mg-md-t-40">
        <div class="promo-header">
            <span class="promo-pill">Member Exclusive</span>
            <h2 class="page-promo-title">Promo</h2>
            <p class="promo-subtitle">Klaim penawaran terbaik Gapyeong Korean BBQ langsung dari genggaman kamu.</p>
        </div>

        @if ($currentMainPromo)
        @php
        $mainStatusKey = $currentMainPromo->status;
        $mainStatusLabel = $statusMeta[$mainStatusKey]['label'] ?? null;
        $mainImage = $currentMainPromo->image ? asset('storage/' . $currentMainPromo->image) : null;

        $mainPeriod = 'Berlaku hingga pemberitahuan selanjutnya';
        if ($currentMainPromo->start_at && $currentMainPromo->end_at) {
        $mainPeriod = $currentMainPromo->start_at->format('d M Y') . ' - ' . $currentMainPromo->end_at->format('d M Y');
        } elseif ($currentMainPromo->start_at) {
        $mainPeriod = 'Mulai ' . $currentMainPromo->start_at->format('d M Y');
        } elseif ($currentMainPromo->end_at) {
        $mainPeriod = 'Berlaku hingga ' . $currentMainPromo->end_at->format('d M Y');
        }
        @endphp

        <div class="main-promo-card">
            <div class="main-promo-top">
                <span class="promo-badge">Promo Utama</span>
                @if ($mainStatusLabel)
                <span class="promo-status status-{{ $mainStatusKey }}">{{ $mainStatusLabel }}</span>
                @endif
            </div>
            <h3 class="main-promo-title">{{ $currentMainPromo->title }}</h3>
            @if ($currentMainPromo->description)
            <p class="main-promo-description">{{ Str::limit($currentMainPromo->description, 180) }}</p>
            @endif

            <div class="main-promo-meta">
                <div class="meta-item">
                    <span class="meta-label">Periode Promo</span>
                    <span class="meta-value">{{ $mainPeriod }}</span>
                </div>
                @if ($currentMainPromo->status === 'expired')
                <div class="meta-item">
                    <span class="meta-label">Status</span>
                    <span class="meta-value">Promo telah berakhir, nantikan kejutan berikutnya!</span>
                </div>
                @endif
            </div>

            @if ($mainImage)
            <img src="{{ $mainImage }}" alt="{{ $currentMainPromo->title }}" class="main-promo-illustration">
            @endif
        </div>
        @endif

        <div class="promo-list-section">
            <div class="section-heading">
                <h4>Promo Lainnya</h4>
                @if ($otherPromoCollection->isNotEmpty())
                <span class="section-count">{{ $otherPromoCollection->count() }} promo</span>
                @endif
            </div>

            <div class="promo-list">
                @forelse ($otherPromoCollection as $promo)
                @php
                $statusKey = $promo->status;
                $statusLabel = $statusMeta[$statusKey]['label'] ?? null;
                $promoImage = $promo->image ? asset('storage/' . $promo->image) : null;

                $period = 'Berlaku hingga pemberitahuan selanjutnya';
                if ($promo->start_at && $promo->end_at) {
                $period = $promo->start_at->format('d M Y') . ' - ' . $promo->end_at->format('d M Y');
                } elseif ($promo->start_at) {
                $period = 'Mulai ' . $promo->start_at->format('d M Y');
                } elseif ($promo->end_at) {
                $period = 'Berlaku hingga ' . $promo->end_at->format('d M Y');
                }
                @endphp

                <article class="promo-card">
                    <div class="promo-thumb">
                        @if ($promoImage)
                        <img src="{{ $promoImage }}" alt="{{ $promo->title }}">
                        @else
                        <i class="fas fa-ticket-alt"></i>
                        @endif
                    </div>
                    <div class="promo-info">
                        <div class="promo-info-top">
                            <h5 class="promo-item-title">{{ $promo->title }}</h5>
                            @if ($statusLabel)
                            <span class="promo-status-badge status-{{ $statusKey }}">{{ $statusLabel }}</span>
                            @endif
                        </div>
                        @if ($promo->description)
                        <p class="promo-desc">{{ Str::limit($promo->description, 140) }}</p>
                        @endif
                        <div class="promo-meta">
                            <span class="meta-label">Periode</span>
                            <span class="meta-value">{{ $period }}</span>
                        </div>
                    </div>
                </article>
                @empty
                <div class="empty-state">
                    <strong>Belum ada promo terbaru.</strong>
                    <span>Stay tuned! Kami akan segera menghadirkan promo menarik lainnya khusus untuk member setia.</span>
                </div>
                @endforelse
            </div>
        </div>

        @if (! $hasPromos)
        <div class="empty-state">
            <strong>Kamu belum punya promo aktif.</strong>
            <span>Begitu promo tersedia, kami akan langsung memberi tahu kamu di halaman ini.</span>
        </div>
        @endif
    </div>
</div>
@endsection