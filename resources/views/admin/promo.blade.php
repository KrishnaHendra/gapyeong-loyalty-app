@extends('admin.template')

@section('title', 'Promo')

@section('content')
@php
use Illuminate\Support\Facades\Storage;

$mainPromo = $promos->firstWhere('id', $mainPromoId);
$statusConfig = [
'active' => ['label' => 'Sedang berlangsung', 'class' => 'badge-success'],
'upcoming' => ['label' => 'Segera hadir', 'class' => 'badge-warning'],
'expired' => ['label' => 'Berakhir', 'class' => 'badge-secondary'],
];

$formatDateTime = function ($date) {
return $date ? $date->timezone(config('app.timezone'))->format('d M Y - H:i') : null;
};
@endphp

<style>
    .promo-main-card {
        border-radius: 28px;
        overflow: hidden;
        position: relative;
        color: #fff;
        background: linear-gradient(135deg, #5934eb 0%, #ff6f91 100%);
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        box-shadow: 0 26px 65px -32px rgba(0, 0, 0, 0.55);
    }

    .promo-main-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(88, 52, 235, 0.86) 0%, rgba(255, 111, 145, 0.86) 100%);
        z-index: 0;
    }

    .promo-main-card:not(.has-image)::before {
        display: none;
    }

    .promo-main-card .card-body {
        position: relative;
        z-index: 1;
    }

    .promo-card {
        border-radius: 22px;
        border: none;
        background: #fff;
        box-shadow: 0 20px 45px -25px rgba(31, 35, 53, 0.35);
        overflow: hidden;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .promo-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 26px 55px -28px rgba(31, 35, 53, 0.45);
    }

    .promo-card-image {
        height: 180px;
        background-size: cover;
        background-position: center;
        position: relative;
        background-image: linear-gradient(135deg, #ffe29f 0%, #ffa99f 48%, #ff719a 100%);
    }

    .promo-card-image::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(18, 23, 39, 0) 0%, rgba(18, 23, 39, 0.45) 100%);
    }

    .promo-card-body {
        padding: 20px 22px 22px;
    }

    .badge-rounded {
        border-radius: 999px;
        padding: 6px 14px;
        font-size: .75rem;
        letter-spacing: .4px;
    }

    .promo-actions button,
    .promo-actions a {
        border-radius: 12px;
    }

    @media (max-width: 575.98px) {
        .promo-card-image {
            height: 160px;
        }

        .promo-card-body {
            padding: 18px 18px 20px;
        }

        .promo-main-card {
            border-radius: 24px;
        }
    }
</style>

<div class="container">
    <div class="az-content-body pd-0 pd-md-30 mg-t-20 mg-md-t-40">
        @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show rounded-20" role="alert">
            <span class="tx-semibold">{{ session('status') }}</span>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-20" role="alert">
            <span class="tx-semibold d-block mb-1">Terdapat beberapa kesalahan pada formulir.</span>
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between mg-b-20">
            <div class="mg-b-15 mg-md-b-0">
                <h4 class="tx-24 tx-semibold mb-1">Kelola Promo</h4>
                <p class="tx-color-03 mb-0">Atur promo utama dan daftar promo lain yang tampil ke pengguna.</p>
            </div>
            <button class="btn btn-primary btn-rounded" data-toggle="modal" data-target="#createPromoModal">
                <i class="typcn typcn-plus"></i> Tambah Promo
            </button>
        </div>

        <div class="card promo-main-card shadow-none {{ $mainPromo && $mainPromo->image ? 'has-image' : '' }}"
            @if($mainPromo && $mainPromo->image)
            style="background-image: url('{{ Storage::disk('public')->url($mainPromo->image) }}');"
            @endif>
            <div class="card-body pd-30 pd-lg-40">
                @if($mainPromo)
                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between">
                    <div class="mg-b-20 mg-lg-b-0">
                        <span class="badge badge-light badge-rounded tx-semibold text-uppercase">Promo Utama</span>
                        <h3 class="tx-28 tx-semibold mg-t-15 mg-b-10">{{ $mainPromo->title }}</h3>
                        <p class="tx-15 op-85 mb-0">{{ $mainPromo->description ?: 'Belum ada deskripsi promo.' }}</p>
                    </div>
                    <div class="d-flex flex-column align-items-start align-items-lg-end">
                        <span class="tx-12 tx-uppercase tx-spacing-1 op-75 mb-2">Periode Promo</span>
                        @php
                        $start = $formatDateTime($mainPromo->start_at);
                        $end = $formatDateTime($mainPromo->end_at);
                        @endphp
                        <h6 class="tx-semibold mb-1">
                            @if($start && $end)
                            {{ $start }} — {{ $end }}
                            @elseif($start)
                            Mulai {{ $start }}
                            @else
                            Berlaku tanpa tanggal mulai
                            @endif
                        </h6>
                        <span class="op-80">{{ $end ? 'Berakhir sesuai tanggal yang ditentukan' : 'Tidak ada tanggal akhir' }}</span>
                    </div>
                </div>
                @else
                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between">
                    <div>
                        <span class="badge badge-light badge-rounded tx-semibold text-uppercase">Belum ada promo utama</span>
                        <h3 class="tx-26 tx-semibold mg-t-15">Mulai susun highlight promo Anda</h3>
                        <p class="tx-15 op-85 mb-0">Tambahkan promo baru lalu tandai sebagai promo utama agar tampil lebih menonjol bagi pengguna.</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div class="mg-t-30">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="tx-20 tx-semibold mb-0">Daftar Promo</h5>
                <span class="tx-13 tx-color-03">{{ $promos->count() }} promo terdaftar</span>
            </div>

            <div class="row row-sm">
                @forelse($promos as $promo)
                @php
                $cardStart = $formatDateTime($promo->start_at);
                $cardEnd = $formatDateTime($promo->end_at);
                $statusMeta = $statusConfig[$promo->status] ?? $statusConfig['active'];
                $imageUrl = $promo->image ? Storage::disk('public')->url($promo->image) : null;
                @endphp
                <div class="col-12 col-md-6 col-lg-4 mg-b-20">
                    <div class="card promo-card h-100">
                        <div class="promo-card-image" @if($imageUrl) style="background-image: url('{{ $imageUrl }}');" @endif></div>
                        <div class="promo-card-body d-flex flex-column h-100">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge badge-rounded {{ $statusMeta['class'] }}">{{ $statusMeta['label'] }}</span>
                                @if($promo->is_active)
                                <span class="badge badge-rounded badge-primary">Promo Utama</span>
                                @endif
                            </div>
                            <h5 class="tx-18 tx-semibold mb-2">{{ $promo->title }}</h5>
                            <p class="tx-14 tx-color-02 flex-grow-1" style="min-height: 64px;">{{ $promo->description ?: 'Belum ada deskripsi.' }}</p>
                            <div class="tx-12 tx-color-03 mb-3">
                                <i class="typcn typcn-calendar-outline tx-14 align-middle mr-1"></i>
                                @if($cardStart && $cardEnd)
                                {{ $cardStart }} — {{ $cardEnd }}
                                @elseif($cardStart)
                                Mulai {{ $cardStart }} - Tanpa akhir
                                @elseif($cardEnd)
                                Berlaku hingga {{ $cardEnd }}
                                @else
                                Tidak ada batasan tanggal
                                @endif
                            </div>
                            <div class="d-flex flex-wrap promo-actions">
                                <button type="button" class="btn btn-sm btn-outline-primary mr-2 mb-2" data-toggle="modal" data-target="#editPromoModal-{{ $promo->id }}">
                                    <i class="typcn typcn-edit"></i> Edit
                                </button>
                                @if(!$promo->is_active)
                                <form method="POST" action="{{ route('admin.promo.main', $promo) }}" class="mr-2 mb-2">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        <i class="typcn typcn-star"></i> Jadikan Utama
                                    </button>
                                </form>
                                @endif
                                <form method="POST" action="{{ route('admin.promo.destroy', $promo) }}" class="ml-auto mb-2 js-delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="typcn typcn-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Promo Modal -->
                <div class="modal fade" id="editPromoModal-{{ $promo->id }}" tabindex="-1" role="dialog" aria-labelledby="editPromoLabel-{{ $promo->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                        <div class="modal-content rounded-20">
                            <form method="POST" action="{{ route('admin.promo.update', $promo) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-header border-0 pb-0">
                                    <div>
                                        <h5 class="modal-title tx-semibold" id="editPromoLabel-{{ $promo->id }}">Edit Promo</h5>
                                        <p class="tx-13 tx-color-03 mb-0">Perbarui detail promo Anda.</p>
                                    </div>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body pt-0">
                                    <div class="form-group">
                                        <label class="tx-semibold">Judul Promo</label>
                                        <input type="text" class="form-control" name="title" value="{{ old('title', $promo->title) }}" required maxlength="120">
                                    </div>
                                    <div class="form-group">
                                        <label class="tx-semibold">Deskripsi</label>
                                        <textarea class="form-control" rows="3" name="description" maxlength="1000" placeholder="Ceritakan detail promo">{{ old('description', $promo->description) }}</textarea>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label class="tx-semibold">Mulai</label>
                                            <input type="datetime-local" class="form-control" name="start_at" value="{{ old('start_at', optional($promo->start_at)->format('Y-m-d\TH:i')) }}">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="tx-semibold">Berakhir</label>
                                            <input type="datetime-local" class="form-control" name="end_at" value="{{ old('end_at', optional($promo->end_at)->format('Y-m-d\TH:i')) }}">
                                            <small class="form-text text-muted">Kosongkan jika promo tidak memiliki tanggal akhir.</small>
                                        </div>
                                    </div>
                                    <div class="custom-control custom-switch mb-3">
                                        <input type="checkbox" class="custom-control-input" id="mainPromoSwitch-{{ $promo->id }}" name="is_active" value="1" {{ old('is_active', $promo->is_active) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="mainPromoSwitch-{{ $promo->id }}">Jadikan promo utama</label>
                                    </div>
                                    <div class="form-group mb-0">
                                        <label class="tx-semibold">Banner Promo</label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" name="image" accept="image/*">
                                            <label class="custom-file-label">Pilih gambar baru (opsional)</label>
                                        </div>
                                        @if($promo->image)
                                        <small class="form-text text-muted">Gambar saat ini akan diganti jika Anda mengunggah yang baru.</small>
                                        @endif
                                    </div>
                                </div>
                                <div class="modal-footer border-0 pt-0">
                                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="card promo-card text-center py-5">
                        <div class="card-body">
                            <h5 class="tx-semibold mb-2">Belum ada promo</h5>
                            <p class="tx-color-03 mb-3">Tambahkan promo baru untuk mulai menampilkan penawaran spesial ke pengguna.</p>
                            <button class="btn btn-primary btn-rounded" data-toggle="modal" data-target="#createPromoModal">Tambah Promo Pertama</button>
                        </div>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Create Promo Modal -->
<div class="modal fade" id="createPromoModal" tabindex="-1" role="dialog" aria-labelledby="createPromoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content rounded-20">
            <form method="POST" action="{{ route('admin.promo.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <div>
                        <h5 class="modal-title tx-semibold" id="createPromoLabel">Tambah Promo</h5>
                        <p class="tx-13 tx-color-03 mb-0">Susun penawaran baru untuk menarik perhatian pelanggan.</p>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body pt-0">
                    <div class="form-group">
                        <label class="tx-semibold">Judul Promo</label>
                        <input type="text" class="form-control" name="title" value="{{ old('title') }}" required maxlength="120" placeholder="Contoh: Diskon 30% Menu Spesial">
                    </div>
                    <div class="form-group">
                        <label class="tx-semibold">Deskripsi</label>
                        <textarea class="form-control" rows="3" name="description" maxlength="1000" placeholder="Ceritakan syarat dan ketentuan promo">{{ old('description') }}</textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="tx-semibold">Mulai</label>
                            <input type="datetime-local" class="form-control" name="start_at" value="{{ old('start_at') }}">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="tx-semibold">Berakhir</label>
                            <input type="datetime-local" class="form-control" name="end_at" value="{{ old('end_at') }}">
                            <small class="form-text text-muted">Kosongkan jika promo tidak memiliki tanggal akhir.</small>
                        </div>
                    </div>
                    <div class="custom-control custom-switch mb-3">
                        <input type="checkbox" class="custom-control-input" id="mainPromoSwitch-create" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }}>
                        <label class="custom-control-label" for="mainPromoSwitch-create">Jadikan sebagai promo utama</label>
                    </div>
                    <div class="form-group mb-0">
                        <label class="tx-semibold">Banner Promo</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" name="image" accept="image/*" id="promoImageInput">
                            <label class="custom-file-label" for="promoImageInput">Pilih gambar promo (disarankan 16:9)</label>
                        </div>
                        <small class="form-text text-muted">Ukuran maksimal 5MB. Format yang didukung: JPG, PNG, WEBP.</small>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Promo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function() {
        'use strict';

        var fileInputs = document.querySelectorAll('.custom-file-input');
        Array.prototype.forEach.call(fileInputs, function(input) {
            input.addEventListener('change', function(e) {
                var fileName = e.target.files.length ? e.target.files[0].name : 'Pilih file';
                var label = e.target.nextElementSibling;
                if (label && label.classList.contains('custom-file-label')) {
                    label.textContent = fileName;
                }
            });
        });

        var deleteForms = document.querySelectorAll('.js-delete-form');
        Array.prototype.forEach.call(deleteForms, function(form) {
            form.addEventListener('submit', function(e) {
                if (!confirm('Hapus promo ini? Tindakan tidak dapat dibatalkan.')) {
                    e.preventDefault();
                }
            });
        });
    })();
</script>
@endsection