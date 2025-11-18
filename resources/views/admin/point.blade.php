@extends('admin.template')

@section('title', 'Point Setting')

@section('content')
@php
$amountValue = old('amount_per_point', $setting->amount_per_point ?? 20000);
$pointsValue = old('points_rewarded', $setting->points_rewarded ?? 10);
$previewAmount = $activePreviewAmount ?? ($amountValue * 5);
$minSliderValue = max(1000, $amountValue);
$maxSliderValue = max($minSliderValue, $amountValue * 20);
$previewAmount = min(max($previewAmount, $minSliderValue), $maxSliderValue);
$sliderStep = max(1000, max(1, intdiv($minSliderValue, 2)));
$formattedAmount = number_format($amountValue, 0, ',', '.');
$formattedPoints = number_format($pointsValue, 0, ',', '.');
$lastUpdatedAt = optional($setting->updated_at)->diffForHumans();
@endphp

<div class="container">
    <div class="az-content-body pd-0 pd-md-30 mg-t-20 mg-md-t-40">
        @if (session('status'))
        <div id="pointSuccessAlert" class="alert alert-success rounded-20 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between fade show" role="alert">
            <span class="tx-semibold">{{ session('status') }}</span>
            <a href="#point-form" class="btn btn-sm btn-outline-success rounded-pill mg-t-10 mg-sm-t-0" data-alert-action="dismiss">Atur lagi</a>
        </div>
        @endif

        <div class="card bd-0 shadow-none" style="border-radius: 28px; background: linear-gradient(135deg, #ff9966 0%, #ff5e62 100%);">
            <div class="card-body text-white pd-30">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between">
                    <div class="mg-b-20 mg-md-b-0">
                        <span class="tx-12 tx-uppercase op-75">Rasio penukaran poin</span>
                        <h3 class="tx-24 tx-semibold mg-b-10">Rp {{ $formattedAmount }} ➜ {{ $formattedPoints }} poin</h3>
                        <p class="op-80 mg-b-0">Sesuaikan agar sesuai dengan strategi loyalitas yang ingin Anda terapkan.</p>
                    </div>
                    <div class="rounded-20" style="background: rgba(255, 255, 255, 0.15); padding: 18px 22px; min-width: 220px;">
                        <span class="tx-12 tx-uppercase op-75">Simulasi cepat</span>
                        <h5 class="tx-semibold mg-b-5" id="previewResult">Rp {{ number_format($previewAmount, 0, ',', '.') }} ➜ {{ $setting->calculatePoints($previewAmount) }} poin</h5>
                        <p class="tx-12 op-75 mg-b-0">Gunakan slider di bawah untuk mengubah simulasi nominal.</p>
                    </div>
                </div>

                <div class="mg-t-25 w-100">
                    <label for="preview_slider" class="tx-uppercase tx-spacing-1 tx-12 op-75">Simulasi nominal</label>
                    <div class="rounded-25" style="background: rgba(255, 255, 255, 0.18); padding: 18px 20px;">
                        <input type="range" class="custom-range" id="preview_slider" min="{{ $minSliderValue }}" max="{{ $maxSliderValue }}" step="{{ $sliderStep }}" value="{{ $previewAmount }}">
                        <div class="d-flex justify-content-between tx-12 op-80 mg-t-5" id="sliderLabels">
                            <span>Min: Rp {{ number_format($minSliderValue, 0, ',', '.') }}</span>
                            <span id="sliderValue">Rp {{ number_format($previewAmount, 0, ',', '.') }}</span>
                            <span>Max: Rp {{ number_format($maxSliderValue, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="mg-t-25">
                    <div class="tx-12 tx-uppercase op-75">Terakhir diperbarui</div>
                    <div class="tx-14 tx-semibold">{{ $lastUpdatedAt ? $lastUpdatedAt : 'Belum pernah diperbarui' }}</div>
                    @if ($lastUpdatedBy)
                    <div class="tx-12 op-75">oleh {{ $lastUpdatedBy }}</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card bd-0 shadow-sm mg-t-25" style="border-radius: 24px;">
            <div class="card-body pd-25 pd-md-30">
                <h5 class="tx-20 tx-semibold mg-b-20">Sesuaikan pengaturan poin</h5>
                <p class="tx-13 tx-color-03 mg-b-25">Masukkan nominal transaksi minimum dan jumlah poin yang ingin diberikan.</p>

                <form id="point-form" method="POST" action="{{ route('admin.point.update') }}" class="d-flex flex-column">
                    @csrf
                    <div class="form-group">
                        <label for="amount_per_point" class="tx-semibold tx-13 text-uppercase tx-spacing-1">Nominal Rupiah</label>
                        <div class="input-group input-group-lg rounded-20 overflow-hidden">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-transparent tx-semibold">Rp</span>
                            </div>
                            <input type="number" inputmode="numeric" min="1000" step="1000" class="form-control" id="amount_per_point" name="amount_per_point" value="{{ $amountValue }}" placeholder="Contoh: 20000" required>
                        </div>
                        <small class="form-text text-muted">Minimal Rp 1.000. Nilai ini menentukan kelipatan transaksi untuk mendapatkan poin.</small>
                        @error('amount_per_point')
                        <div class="text-danger tx-13 mg-t-5">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mg-t-10">
                        <label for="points_rewarded" class="tx-semibold tx-13 text-uppercase tx-spacing-1">Jumlah Poin</label>
                        <div class="input-group input-group-lg rounded-20 overflow-hidden">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-transparent"><i class="typcn typcn-star"></i></span>
                            </div>
                            <input type="number" min="1" class="form-control" id="points_rewarded" name="points_rewarded" value="{{ $pointsValue }}" placeholder="Contoh: 10" required>
                        </div>
                        <small class="form-text text-muted">Jumlah poin yang akan diberikan setiap mencapai nominal di atas.</small>
                        @error('points_rewarded')
                        <div class="text-danger tx-13 mg-t-5">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-lg rounded-pill mt-3">Simpan Pengaturan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.getElementById('pointSuccessAlert');
        if (successAlert) {
            const dismissLink = successAlert.querySelector('[data-alert-action="dismiss"]');
            const hideAlert = () => {
                $(successAlert).fadeOut(250, function() {
                    successAlert.remove();
                });
            };

            const timeoutId = setTimeout(hideAlert, 5000);

            if (dismissLink) {
                dismissLink.addEventListener('click', function() {
                    clearTimeout(timeoutId);
                    hideAlert();
                });
            }
        }

        const amountInput = document.getElementById('amount_per_point');
        const pointsInput = document.getElementById('points_rewarded');
        const slider = document.getElementById('preview_slider');
        const sliderValue = document.getElementById('sliderValue');
        const previewResult = document.getElementById('previewResult');

        const formatter = new Intl.NumberFormat('id-ID');

        function calculatePoints(amount, baseAmount, rewards) {
            if (!baseAmount || baseAmount <= 0) {
                return 0;
            }
            return Math.floor(amount / baseAmount) * rewards;
        }

        function updatePreview() {
            const baseAmount = parseInt(amountInput.value, 10) || 0;
            const rewards = parseInt(pointsInput.value, 10) || 0;
            const currentAmount = parseInt(slider.value, 10) || 0;
            const points = calculatePoints(currentAmount, baseAmount, rewards);

            sliderValue.textContent = 'Rp ' + formatter.format(currentAmount);
            previewResult.textContent = 'Rp ' + formatter.format(currentAmount) + ' ➜ ' + formatter.format(points) + ' poin';

            const minSlider = Math.max(1000, baseAmount);
            const maxSlider = Math.max(minSlider, baseAmount * 20);
            slider.max = maxSlider;
            slider.min = minSlider;
            slider.step = Math.max(1000, Math.floor(Math.max(minSlider, 1) / 2));

            if (currentAmount < minSlider) {
                const safeAmount = baseAmount > 0 ? baseAmount : minSlider;
                slider.value = safeAmount;
                sliderValue.textContent = 'Rp ' + formatter.format(safeAmount);
                previewResult.textContent = 'Rp ' + formatter.format(safeAmount) + ' ➜ ' + formatter.format(calculatePoints(safeAmount, baseAmount, rewards)) + ' poin';
            }
        }

        amountInput.addEventListener('input', updatePreview);
        pointsInput.addEventListener('input', updatePreview);
        slider.addEventListener('input', updatePreview);

        updatePreview();
    });
</script>
@endsection