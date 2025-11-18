@extends('member.template')

@section('title', 'QR Code Member')

@section('content')
@php
$member = $user ?? auth()->user();
$qrValue = $member?->id;
$memberId = $qrValue ? ('#' . str_pad($qrValue, 5, '0', STR_PAD_LEFT)) : null;
@endphp

<style>
    .barcode-wrapper {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .barcode-card {
        border-radius: 32px;
        background: linear-gradient(180deg, #ffffff 0%, #f8f9ff 100%);
        box-shadow: 0 24px 50px rgba(69, 58, 148, 0.18);
        padding: 32px 28px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .barcode-card::before {
        content: '';
        position: absolute;
        inset: auto -80px -120px auto;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: rgba(69, 58, 148, 0.1);
        z-index: 0;
    }

    .barcode-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(69, 58, 148, 0.12);
        color: #453a94;
        font-size: 12px;
        letter-spacing: .08em;
        font-weight: 700;
        text-transform: uppercase;
        position: relative;
        z-index: 1;
    }

    .barcode-card h2 {
        font-size: 26px;
        font-weight: 700;
        color: #1b2838;
        margin: 16px 0 10px;
        position: relative;
        z-index: 1;
    }

    .barcode-card p {
        font-size: 14px;
        color: #546477;
        margin-bottom: 18px;
        position: relative;
        z-index: 1;
    }

    .barcode-display {
        margin: 24px auto 18px;
        padding: 18px 16px;
        background: #fff;
        border-radius: 22px;
        border: 1px dashed rgba(69, 58, 148, 0.18);
        position: relative;
        z-index: 1;
        max-width: 360px;
    }

    .barcode-display canvas {
        width: 100% !important;
        height: auto !important;
    }

    .barcode-value {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
        position: relative;
        z-index: 1;
    }

    .barcode-note {
        font-size: 12px;
        color: #64748b;
        position: relative;
        z-index: 1;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
        color: #453a94;
    }

    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 18px;
    }

    .action-buttons .btn {
        border-radius: 999px;
        font-weight: 600;
        padding: 10px 18px;
    }

    @media (min-width: 768px) {
        .barcode-card {
            padding: 40px;
        }

        .action-buttons {
            flex-direction: row;
            justify-content: center;
        }
    }
</style>

<div class="container">
    <div class="az-content-body pd-20 pd-md-30 mg-t-20 mg-md-t-40">
        <div class="barcode-wrapper">
            <a href="{{ route('member.dashboard') }}" class="back-link"><i class="typcn typcn-arrow-left"></i> Kembali ke dashboard</a>

            <div class="barcode-card">
                <span class="barcode-badge"><i class="fas fa-qrcode"></i> Siap Dipindai</span>
                <h2>QR Code Member</h2>
                <p>Tunjukkan QR code ini kepada kasir untuk memproses transaksi dan perolehan poin kamu.</p>

                <div class="barcode-display">
                    @if ($qrValue)
                    <div id="member-qrcode" role="img" aria-label="QR code member"></div>
                    @else
                    <div class="text-danger">QR code belum tersedia</div>
                    @endif
                </div>

                @if ($memberId)
                <div class="barcode-value">ID Member {{ $memberId }}</div>
                @endif
                <div class="barcode-note">Pastikan layar dalam keadaan terang agar pemindaian berjalan lancar.</div>

                <div class="action-buttons">
                    <a href="{{ route('member.promo') }}" class="btn btn-primary"><i class="typcn typcn-gift mg-r-5"></i> Promo Terkini</a>
                    <a href="{{ route('member.dashboard') }}" class="btn btn-outline-primary">Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

@if ($qrValue)
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof QRCode !== 'undefined') {
            new QRCode(document.getElementById('member-qrcode'), {
                text: '{{ $qrValue }}',
                width: 220,
                height: 220,
                colorDark: '#1e293b',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.M
            });
        }
    });
</script>
@endif
@endsection

