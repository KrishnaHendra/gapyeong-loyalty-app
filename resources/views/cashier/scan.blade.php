@extends('cashier.template')

@section('title', 'Scan Barcode')

@section('content')
@php
/** @var \App\Models\PointSetting|null $pointSetting */
$amountPerPoint = optional($pointSetting)->amount_per_point;
$pointsRewarded = optional($pointSetting)->points_rewarded;
@endphp

<div class="container pd-0 pd-md-30">
    <div class="az-content-body pd-20 pd-md-30">
        <div class="mb-3">
            <a href="{{ url()->previous() === url()->current() ? route('cashier.dashboard') : url()->previous() }}" class="btn btn-link tx-semibold px-0">
                <i class="typcn typcn-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card bd-0 shadow-sm mb-3" style="border-radius: 24px;">
            <div class="card-body pd-20 pd-md-30">
                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h4 class="tx-semibold mb-2">Scan Barcode Member</h4>
                        <p class="tx-13 tx-md-14 tx-color-03 mb-0">Arahkan kamera ke QR Code pada aplikasi member. Setelah terdeteksi, pilih aksi penambahan atau pengurangan poin.</p>
                    </div>
                    <div class="text-md-right">
                        <span class="badge badge-primary tx-11 tx-spacing-2">Mode Kasir</span>
                    </div>
                </div>
                <div class="mt-4">
                    <div id="js-qr-reader" class="rounded-25 overflow-hidden" style="background:#0f172a; min-height: 280px;"></div>
                    <div class="d-flex justify-content-center mt-3">
                        <button id="js-rescan-button" class="btn btn-outline-secondary btn-sm rounded-pill d-none">Scan Ulang</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="js-member-section" class="d-none">
            <div class="card bd-0 shadow" style="border-radius: 24px; background: linear-gradient(135deg, #312e81 0%, #1e3a8a 100%);">
                <div class="card-body pd-20 pd-md-30 text-white">
                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between">
                        <div class="mb-3 mb-md-0">
                            <span class="badge badge-light text-dark tx-10 tx-spacing-2 mb-2">Member terdeteksi</span>
                            <h4 class="tx-semibold mb-1" id="js-member-name">-</h4>
                            <div class="tx-13 op-80" id="js-member-email"></div>
                            <div class="tx-12 op-60 mt-1" id="js-member-phone"></div>
                        </div>
                        <div class="text-md-right">
                            <div class="tx-11 text-uppercase tx-spacing-2 op-60">Point Balance</div>
                            <div class="tx-28 tx-semibold" id="js-member-points">0</div>
                            <div class="tx-11 op-60 mt-1">Total transaksi: <span id="js-member-transaction-count">0</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row row-sm mt-3">
                <div class="col-12 col-lg-6 mb-3">
                    <div class="card bd-0 shadow-sm h-100" style="border-radius: 20px;">
                        <div class="card-body pd-20 pd-md-25">
                            <div class="d-flex align-items-center mb-3">
                                <div class="d-flex align-items-center justify-content-center mr-3" style="width: 48px; height: 48px; border-radius: 16px; background: rgba(16,185,129,0.1); color: #10b981;">
                                    <i class="typcn typcn-arrow-up tx-20"></i>
                                </div>
                                <div>
                                    <h5 class="tx-semibold mb-0">Penambahan Poin</h5>
                                    @if($amountPerPoint && $pointsRewarded)
                                    <small class="tx-color-03">Rp{{ number_format($amountPerPoint, 0, ',', '.') }} =&nbsp;{{ $pointsRewarded }} poin</small>
                                    @else
                                    <small class="text-danger">Belum ada pengaturan poin dari admin.</small>
                                    @endif
                                </div>
                            </div>

                            <form id="js-form-credit">
                                <input type="hidden" name="type" value="credit">
                                <div class="form-group">
                                    <label for="js-credit-amount" class="tx-semibold">Nominal Transaksi (Rp)</label>
                                    <input type="number" inputmode="numeric" min="0" class="form-control" id="js-credit-amount" placeholder="cth: 200000" {{ $amountPerPoint && $pointsRewarded ? '' : 'disabled' }}>
                                </div>
                                <div class="form-group">
                                    <label class="tx-semibold">Poin yang akan didapat</label>
                                    <div class="d-flex align-items-center">
                                        <div class="badge badge-pill badge-success tx-15 tx-semibold px-3 py-2 mr-2" id="js-credit-preview-points">0</div>
                                        <small class="tx-color-03"> otomatis dihitung dari nominal</small>
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="js-credit-notes" class="tx-semibold">Catatan (opsional)</label>
                                    <textarea class="form-control" id="js-credit-notes" rows="2" placeholder="Catatan tambahan"></textarea>
                                </div>
                                <button type="submit" class="btn btn-success btn-block rounded-pill" {{ $amountPerPoint && $pointsRewarded ? '' : 'disabled' }}>Tambah Poin</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6 mb-3">
                    <div class="card bd-0 shadow-sm h-100" style="border-radius: 20px;">
                        <div class="card-body pd-20 pd-md-25">
                            <div class="d-flex align-items-center mb-3">
                                <div class="d-flex align-items-center justify-content-center mr-3" style="width: 48px; height: 48px; border-radius: 16px; background: rgba(239,68,68,0.1); color: #ef4444;">
                                    <i class="typcn typcn-arrow-down tx-20"></i>
                                </div>
                                <div>
                                    <h5 class="tx-semibold mb-0">Pengurangan Poin</h5>
                                    <small class="tx-color-03">Input sesuai kebutuhan pelanggan</small>
                                </div>
                            </div>

                            <form id="js-form-debit">
                                <input type="hidden" name="type" value="debit">
                                <div class="form-group">
                                    <label for="js-debit-points" class="tx-semibold">Jumlah Poin yang dikurangi</label>
                                    <input type="number" inputmode="numeric" min="1" class="form-control" id="js-debit-points" placeholder="cth: 50">
                                </div>
                                <div class="form-group mb-3">
                                    <label for="js-debit-notes" class="tx-semibold">Catatan (opsional)</label>
                                    <textarea class="form-control" id="js-debit-notes" rows="2" placeholder="Catatan tambahan"></textarea>
                                </div>
                                <button type="submit" class="btn btn-outline-danger btn-block rounded-pill">Kurangi Poin</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="js-scan-config"
    data-lookup-url="{{ route('cashier.scan.lookup') }}"
    data-store-url="{{ route('cashier.transactions.store') }}"
    data-csrf-token="{{ csrf_token() }}"
    data-amount-per-point="{{ (int) ($amountPerPoint ?? 0) }}"
    data-points-rewarded="{{ (int) ($pointsRewarded ?? 0) }}"
    style="display: none;"></div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    (function() {
        // Sebelumnya menggunakan helper Blade di dalam script:
        // const lookupUrl = [Blade helper];
        // Pendekatan baru: ambil konfigurasi dari elemen data attribute agar editor tidak salah parsing.
        // const lookupUrl = @json(route('cashier.scan.lookup'));
        // const storeUrl = @json(route('cashier.transactions.store'));
        // const csrfToken = @json(csrf_token());
        // const amountPerPoint = Number(@json($amountPerPoint ?? 0));
        // const pointsRewarded = Number(@json($pointsRewarded ?? 0));

        const configEl = document.getElementById('js-scan-config');
        const lookupUrl = configEl ? configEl.dataset.lookupUrl : '';
        const storeUrl = configEl ? configEl.dataset.storeUrl : '';
        const csrfToken = configEl ? configEl.dataset.csrfToken : '';
        const amountPerPoint = Number(configEl ? configEl.dataset.amountPerPoint : 0);
        const pointsRewarded = Number(configEl ? configEl.dataset.pointsRewarded : 0);

        let html5Scanner = null;
        let currentMember = null;

        const readerContainer = document.getElementById('js-qr-reader');
        const rescanButton = document.getElementById('js-rescan-button');
        const memberSection = document.getElementById('js-member-section');
        const memberNameEl = document.getElementById('js-member-name');
        const memberEmailEl = document.getElementById('js-member-email');
        const memberPhoneEl = document.getElementById('js-member-phone');
        const memberPointsEl = document.getElementById('js-member-points');
        const memberTransCountEl = document.getElementById('js-member-transaction-count');
        const creditAmountInput = document.getElementById('js-credit-amount');
        const creditPreviewEl = document.getElementById('js-credit-preview-points');
        const creditNotesInput = document.getElementById('js-credit-notes');
        const debitPointsInput = document.getElementById('js-debit-points');
        const debitNotesInput = document.getElementById('js-debit-notes');

        function initScanner() {
            if (html5Scanner) {
                html5Scanner.clear().catch(() => null);
            }

            html5Scanner = new Html5QrcodeScanner('js-qr-reader', {
                fps: 15,
                qrbox: {
                    width: 240,
                    height: 240
                },
                disableFlip: true,
                rememberLastUsedCamera: true,
            }, false);

            html5Scanner.render(handleScanSuccess, handleScanFailure);
        }

        function handleScanSuccess(decodedText) {
            if (!decodedText) {
                return;
            }

            html5Scanner.clear().then(() => {
                html5Scanner = null;
                showRescanButton();
                fetchMember(decodedText.trim());
            }).catch(() => {
                showRescanButton();
                fetchMember(decodedText.trim());
            });
        }

        function handleScanFailure(error) {
            console.debug('Scan error', error);
        }

        function showRescanButton() {
            rescanButton.classList.remove('d-none');
        }

        rescanButton.addEventListener('click', function(event) {
            event.preventDefault();
            rescanButton.classList.add('d-none');
            readerContainer.innerHTML = '';
            memberSection.classList.add('d-none');
            currentMember = null;
            initScanner();
        });

        function fetchMember(identifier) {
            Swal.fire({
                title: 'Memindai member...',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading(),
            });

            fetch(lookupUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        identifier
                    })
                })
                .then(async (response) => {
                    if (response.ok) {
                        return response.json();
                    }

                    const data = await response.json().catch(() => ({}));
                    throw new Error(data.message || (data.errors ? Object.values(data.errors).flat().join('\n') : 'Barcode tidak valid.'));
                })
                .then((payload) => {
                    currentMember = payload.data;
                    updateMemberSection(payload.data);
                    Swal.close();
                })
                .catch((error) => {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: error.message,
                    });
                });
        }

        function updateMemberSection(member) {
            memberNameEl.textContent = member.name;
            memberEmailEl.textContent = member.email || '-';
            memberPhoneEl.textContent = member.phone || 'No. telepon belum tersedia';
            memberPointsEl.textContent = formatNumber(member.point_balance);
            memberTransCountEl.textContent = formatNumber(member.total_transactions);

            memberSection.classList.remove('d-none');
        }

        function formatNumber(value) {
            return new Intl.NumberFormat('id-ID').format(value || 0);
        }

        function calculatePointsFromAmount(amount) {
            if (!amountPerPoint || !pointsRewarded) {
                return 0;
            }

            const nominal = Number(amount || 0);
            if (nominal <= 0) {
                return 0;
            }

            const multiplier = Math.floor(nominal / amountPerPoint);
            return multiplier * pointsRewarded;
        }

        if (creditAmountInput) {
            creditAmountInput.addEventListener('input', function() {
                const amount = this.value;
                const points = calculatePointsFromAmount(amount);
                creditPreviewEl.textContent = formatNumber(points);
            });
        }

        document.getElementById('js-form-credit').addEventListener('submit', function(event) {
            event.preventDefault();

            if (!currentMember) {
                return Swal.fire({
                    icon: 'warning',
                    title: 'Belum ada member',
                    text: 'Scan barcode member terlebih dahulu.'
                });
            }

            const amount = Number(creditAmountInput.value || 0);
            const expectedPoints = calculatePointsFromAmount(amount);

            if (!amount || amount <= 0) {
                return Swal.fire({
                    icon: 'warning',
                    title: 'Nominal belum diisi',
                    text: 'Masukkan nominal transaksi terlebih dahulu.'
                });
            }

            if (!expectedPoints) {
                return Swal.fire({
                    icon: 'info',
                    title: 'Belum memenuhi minimal',
                    text: 'Nominal ini belum cukup untuk mendapatkan poin.'
                });
            }

            submitTransaction({
                user_id: currentMember.id,
                type: 'credit',
                amount,
                notes: creditNotesInput.value,
            });
        });

        document.getElementById('js-form-debit').addEventListener('submit', function(event) {
            event.preventDefault();

            if (!currentMember) {
                return Swal.fire({
                    icon: 'warning',
                    title: 'Belum ada member',
                    text: 'Scan barcode member terlebih dahulu.'
                });
            }

            const points = Number(debitPointsInput.value || 0);

            if (!points || points <= 0) {
                return Swal.fire({
                    icon: 'warning',
                    title: 'Poin belum diisi',
                    text: 'Masukkan jumlah poin yang ingin dikurangi.'
                });
            }

            submitTransaction({
                user_id: currentMember.id,
                type: 'debit',
                points,
                notes: debitNotesInput.value,
            });
        });

        function submitTransaction(payload) {
            Swal.fire({
                title: 'Memproses transaksi...',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading(),
            });

            fetch(storeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(payload),
                })
                .then(async (response) => {
                    const data = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        const message = data.message || (data.errors ? Object.values(data.errors).flat().join('\n') : 'Terjadi kesalahan.');
                        throw new Error(message);
                    }

                    return data;
                })
                .then((data) => {
                    currentMember.point_balance = data.data.member.point_balance;
                    currentMember.total_transactions = Number(currentMember.total_transactions || 0) + 1;
                    updateMemberSection(currentMember);

                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: data.message,
                        confirmButtonColor: '#312e81',
                    });

                    if (payload.type === 'credit') {
                        creditAmountInput.value = '';
                        creditNotesInput.value = '';
                        creditPreviewEl.textContent = '0';
                    } else {
                        debitPointsInput.value = '';
                        debitNotesInput.value = '';
                    }
                })
                .catch((error) => {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: error.message || 'Tidak dapat memproses transaksi.'
                    });
                });
        }

        initScanner();
    })();
</script>
@endsection