@extends('admin.template')

@section('title', 'List User')

@section('content')
@php
$roleThemes = [
'Admin' => [
'slug' => 'admin',
'icon' => 'typcn typcn-key-outline',
],
'Cashier' => [
'slug' => 'cashier',
'icon' => 'typcn typcn-credit-card',
],
'Member' => [
'slug' => 'member',
'icon' => 'typcn typcn-user',
],
];

$baseUserUrl = url('admin/user');
@endphp

<style>
    .user-management-container {
        padding: 16px 0 80px;
    }

    .user-hero-card {
        border-radius: 26px;
        background: linear-gradient(135deg, #23204d 0%, #3d2b7b 100%);
        color: #fff;
        box-shadow: 0 18px 30px rgba(35, 32, 77, 0.25);
    }

    .user-hero-card h2 {
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .user-search {
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 10px 25px rgba(17, 24, 39, 0.08);
    }

    .user-nav-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 6px;
    }

    .user-nav-pills .nav-item {
        flex: 0 0 calc(33.333% - 8px);
        max-width: calc(33.333% - 8px);
    }

    .user-nav-pills .nav-link {
        width: 100%;
        justify-content: center;
    }

    .user-nav-pills .nav-link {
        border-radius: 999px !important;
        padding: 10px 18px;
        margin-right: 10px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: none;
        transition: all 0.25s ease;
    }

    .user-nav-pills .nav-link span.badge {
        border-radius: 999px;
        padding: 6px 10px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        background: rgba(255, 255, 255, 0.18);
        color: inherit;
    }

    .user-nav-pills .nav-link {
        background: #f5f7ff;
        color: #455065;
    }

    .user-nav-pills .nav-link.active {
        color: #fff;
    }

    .user-nav-pills .nav-link.role-admin {
        background: rgba(244, 59, 71, 0.1);
        color: #f43b47;
    }

    .user-nav-pills .nav-link.role-admin.active {
        background: linear-gradient(135deg, #ffb2b7 0%, #ff7b72 100%);
    }

    .user-nav-pills .nav-link.role-cashier {
        background: rgba(0, 204, 204, 0.12);
        color: #009fa0;
    }

    .user-nav-pills .nav-link.role-cashier.active {
        background: linear-gradient(135deg, #00cccc 0%, #3b8dff 100%);
    }

    .user-nav-pills .nav-link.role-member {
        background: rgba(69, 58, 148, 0.12);
        color: #5b4bb3;
    }

    .user-nav-pills .nav-link.role-member.active {
        background: linear-gradient(135deg, #453a94 0%, #9d5cff 100%);
    }

    .user-card {
        border-radius: 24px;
        border: none;
        box-shadow: 0 16px 32px rgba(20, 19, 63, 0.1);
        overflow: hidden;
        margin-bottom: 22px;
    }

    .user-card .card-body {
        padding: 22px 22px 18px;
    }

    .point-balance-badge {
        border-radius: 18px;
        padding: 10px 16px;
        font-weight: 600;
        font-size: 16px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #fff;
    }

    .point-balance-badge.role-admin {
        background: linear-gradient(135deg, #f43b47 0%, #ff7b72 100%);
    }

    .point-balance-badge.role-cashier {
        background: linear-gradient(135deg, #00cccc 0%, #3b8dff 100%);
    }

    .point-balance-badge.role-member {
        background: linear-gradient(135deg, #453a94 0%, #9d5cff 100%);
    }

    .tx-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #8892a6;
        font-weight: 600;
    }

    .transaction-chip {
        border-radius: 16px;
        padding: 6px 12px;
        font-weight: 600;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .transaction-chip.credit {
        color: #1f7a3d;
        background: rgba(34, 197, 94, 0.15);
    }

    .transaction-chip.debit {
        color: #c53030;
        background: rgba(239, 68, 68, 0.15);
    }

    .role-chip {
        border-radius: 999px;
        font-weight: 600;
    }

    .role-chip.role-admin {
        background: rgba(244, 59, 71, 0.12);
        color: #f43b47;
    }

    .role-chip.role-cashier {
        background: rgba(0, 204, 204, 0.12);
        color: #009fa0;
    }

    .role-chip.role-member {
        background: rgba(69, 58, 148, 0.12);
        color: #453a94;
    }

    .user-card-actions .btn {
        border-radius: 14px;
        font-weight: 600;
        padding: 8px 14px;
    }

    @media (min-width: 768px) {
        .user-management-container {
            padding: 24px 0 100px;
        }

        .user-hero-card .card-body {
            padding: 32px;
        }

        .user-card .card-body {
            padding: 26px 28px 24px;
        }
    }
</style>

<div class="container user-management-container">
    <div class="az-content-body pd-0">
        <div class="card user-hero-card">
            <div class="card-body d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between">
                <div class="mb-3 mb-md-0">
                    <span class="badge badge-light tx-semibold text-uppercase tx-10" style="color: #23204d;">Admin Panel</span>
                    <h2 class="mt-2">Kelola Seluruh Pengguna</h2>
                    <p class="mb-0 op-85" style="max-width: 420px;">Pantau dan kelola akun Admin, Cashier, dan Member. Semua informasi telah diringkas agar mudah dilihat, terutama pada tampilan mobile.</p>
                </div>
                <div class="d-flex flex-column align-items-stretch align-items-md-end">
                    <button style="background: white;" type="button" class="btn btn-white btn-block btn-md rounded-pill font-weight-bold mg-b-10" data-toggle="modal" data-target="#createUserModal">
                        <i class="typcn typcn-user-add-outline mr-1"></i> Tambah Pengguna
                    </button>
                    <!-- @if (!empty($summary))
                    <small class="op-75">Total Pengguna: <strong>{{ number_format($summary['total_users'] ?? 0) }}</strong></small>
                    @endif -->
                </div>
            </div>
        </div>

        @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show rounded-20 mt-3" role="alert">
            {{ session('status') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-20 mt-3" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger rounded-20 mt-3">
            <h6 class="tx-semibold mb-2">Terjadi kesalahan:</h6>
            <ul class="pl-3 mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.user') }}" method="GET" class="input-group user-search mt-4">
            <input type="text" class="form-control border-0" name="search" value="{{ $searchTerm ?? '' }}" placeholder="Cari nama, email, atau nomor telepon">
            <div class="input-group-append">
                <button class="btn btn-primary rounded-pill px-4" type="submit">
                    <i class="typcn typcn-zoom-outline mr-1"></i> Cari
                </button>
            </div>
        </form>

        <div class="row row-sm mt-4">
            <div class="col-md-6 mb-3">
                <div class="card bd-0 shadow-sm" style="border-radius: 22px;">
                    <div class="card-body d-flex align-items-center justify-content-between px-4 py-3">
                        <div>
                            <span class="tx-label d-block">Total Pengguna</span>
                            <h4 class="tx-24 tx-semibold mb-0">{{ number_format($summary['total_users'] ?? 0) }} akun</h4>
                        </div>
                        <div class="tx-right">
                            <i class="typcn typcn-group-outline tx-30" style="color:#6f7fd1;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card bd-0 shadow-sm" style="border-radius: 22px;">
                    <div class="card-body d-flex align-items-center justify-content-between px-4 py-3">
                        <div>
                            <span class="tx-label d-block">Total Saldo Point</span>
                            <h4 class="tx-24 tx-semibold mb-0">{{ number_format($summary['total_points'] ?? 0) }} pts</h4>
                        </div>
                        <div class="tx-right">
                            <i class="typcn typcn-starburst-outline tx-30" style="color:#FFD15C;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <ul class="nav nav-pills user-nav-pills" id="roleTab" role="tablist">
                @foreach ($roles as $index => $role)
                @php
                $roleLabel = $role->role_name ?? 'Role ' . $role->id;
                $stats = $roleStats[$role->id] ?? ['count' => 0, 'points' => 0];
                $themeConfig = $roleThemes[$roleLabel] ?? $roleThemes['Member'];
                $themeSlug = $themeConfig['slug'] ?? 'member';
                $iconClass = $themeConfig['icon'] ?? 'typcn typcn-user';
                @endphp
                <li class="nav-item" role="presentation">
                    <a class="nav-link role-{{ $themeSlug }} {{ $loop->first ? 'active' : '' }}" id="tab-{{ $role->id }}" data-toggle="tab" href="#role-{{ $role->id }}" role="tab" aria-controls="role-{{ $role->id }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                        <i class="{{ $iconClass }}"></i>
                        <div class="d-flex flex-column align-items-start">
                            <span>{{ $roleLabel }}</span>
                            <span class="badge">{{ number_format($stats['count']) }} akun</span>
                        </div>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>

        <div class="tab-content mt-4" id="roleTabContent">
            @foreach ($roles as $role)
            @php
            $roleLabel = $role->role_name ?? 'Role ' . $role->id;
            $themeConfig = $roleThemes[$roleLabel] ?? $roleThemes['Member'];
            $themeSlug = $themeConfig['slug'] ?? 'member';
            $iconClass = $themeConfig['icon'] ?? 'typcn typcn-user';
            $usersForRole = $usersByRole->get($role->id, collect());
            @endphp
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="role-{{ $role->id }}" role="tabpanel" aria-labelledby="tab-{{ $role->id }}">
                @if ($usersForRole->isEmpty())
                <div class="card user-card">
                    <div class="card-body text-center py-5">
                        <div class="mb-3">
                            <i class="typcn typcn-box tx-40 tx-color-03"></i>
                        </div>
                        <h5 class="tx-semibold mb-1">Belum ada pengguna</h5>
                        <p class="tx-13 tx-color-03 mb-3">Tambahkan pengguna baru untuk peran {{ strtolower($roleLabel) }} agar mereka dapat mengakses aplikasi.</p>
                        <button type="button" class="btn btn-primary rounded-pill px-4" data-toggle="modal" data-target="#createUserModal">
                            <i class="typcn typcn-user-add-outline mr-1"></i> Tambah Pengguna
                        </button>
                    </div>
                </div>
                @else
                @foreach ($usersForRole as $user)
                @php
                $pointBalance = number_format($user->point_balance ?? 0);
                $transactions = $user->pointTransactions->take(3);
                @endphp
                <div class="card user-card">
                    <div class="card-body">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
                            <div>
                                <h4 class="tx-semibold mb-1">{{ $user->name }}</h4>
                                <div class="d-flex flex-wrap align-items-center tx-13 tx-color-03">
                                    <span class="mr-3"><i class="typcn typcn-mail"></i> {{ $user->email }}</span>
                                    <span><i class="typcn typcn-time"></i> Bergabung {{ optional($user->created_at)->format('d M Y') }}</span>
                                </div>
                            </div>
                             @if ($role->id == 3)
                                 <div class="point-balance-badge role-{{ $themeSlug }}">
                                     <i class="typcn typcn-star"></i>
                                     <span>{{ $pointBalance }} pts</span>
                                 </div>
                             @endif
                        </div>

                        <div class="d-flex flex-column flex-md-row">
                            <div class="flex-fill mb-3 mb-md-0">
                                <div class="d-flex flex-wrap align-items-center">
                                    <span class="badge badge-pill mr-2 role-chip role-{{ $themeSlug }}">{{ $roleLabel }}</span>
                                    <span class="badge badge-pill badge-light">ID #{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <div class="row row-sm mt-3">
                                    <div class="col-6">
                                        <span class="tx-label">Nomor Telepon</span>
                                        <p class="tx-14 tx-semibold mb-0">{{ $user->phone_number ?? 'Belum diisi' }}</p>
                                    </div>
                                    <div class="col-6">
                                        <span class="tx-label">Tanggal Lahir</span>
                                        <p class="tx-14 tx-semibold mb-0">{{ optional($user->date_of_birth)->format('d M Y') ?? 'Belum diisi' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex-fill">
                                <span class="tx-label d-block mb-2">Riwayat Poin Terbaru</span>
                                @if ($transactions->isEmpty())
                                <p class="tx-13 tx-color-03 mb-0">Belum ada aktivitas poin untuk pengguna ini.</p>
                                @else
                                @foreach ($transactions as $transaction)
                                <div class="d-flex align-items-start mb-2">
                                    <span class="transaction-chip {{ $transaction->is_credit ? 'credit' : 'debit' }}">
                                        {{ $transaction->is_credit ? '+' : '-' }}{{ number_format($transaction->points) }} pts
                                    </span>
                                    <div class="ml-2">
                                        <div class="tx-13 tx-semibold">{{ $transaction->label ?? $transaction->direction_label }}</div>
                                        <div class="tx-12 tx-color-03">{{ optional($transaction->transacted_at)->format('d M Y, H:i') }}</div>
                                    </div>
                                </div>
                                @endforeach
                                @endif
                            </div>
                        </div>

                        @php
                        $editUserPayload = [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'phone_number' => $user->phone_number,
                        'date_of_birth' => optional($user->date_of_birth)->format('Y-m-d'),
                        'role_id' => $user->role_id,
                        ];

                        $deleteUserPayload = [
                        'id' => $user->id,
                        'name' => $user->name,
                        ];
                        @endphp

                        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 user-card-actions">
                            <div class="tx-12 tx-color-03">
                                Terakhir diperbarui {{ optional($user->updated_at)->diffForHumans() }}
                            </div>
                            <div>
                                <button type="button" class="btn btn-outline-primary btn-sm mr-2" data-toggle="modal" data-target="#editUserModal" data-user="{{ e(json_encode($editUserPayload)) }}">
                                    <i class="typcn typcn-edit mr-1"></i> Edit
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm" data-toggle="modal" data-target="#deleteUserModal" data-user="{{ e(json_encode($deleteUserPayload)) }}">
                                    <i class="typcn typcn-trash mr-1"></i> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" role="dialog" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 24px;">
            <div class="modal-header border-0">
                <h5 class="modal-title tx-semibold" id="createUserModalLabel">Tambah Pengguna Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.user.store') }}" method="POST" class="modal-body pt-0">
                @csrf
                <div class="form-group">
                    <label class="tx-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label class="tx-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label class="tx-semibold">Nomor Telepon</label>
                    <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number') }}" placeholder="Opsional">
                </div>
                <div class="form-group">
                    <label class="tx-semibold">Tanggal Lahir</label>
                    <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}">
                </div>
                <div class="form-group">
                    <label class="tx-semibold">Peran</label>
                    <select name="role_id" class="form-control" required>
                        <option value="" disabled {{ old('role_id') ? '' : 'selected' }}>Pilih Peran</option>
                        @foreach ($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                            {{ $role->role_name ?? 'Role ' . $role->id }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="tx-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="tx-semibold">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="d-flex justify-content-end pt-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill mr-2" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" role="dialog" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 24px;">
            <div class="modal-header border-0">
                <h5 class="modal-title tx-semibold" id="editUserModalLabel">Edit Data Pengguna</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" class="modal-body pt-0" id="editUserForm">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label class="tx-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="tx-semibold">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="tx-semibold">Nomor Telepon</label>
                    <input type="text" name="phone_number" class="form-control" placeholder="Opsional">
                </div>
                <div class="form-group">
                    <label class="tx-semibold">Tanggal Lahir</label>
                    <input type="date" name="date_of_birth" class="form-control">
                </div>
                <div class="form-group">
                    <label class="tx-semibold">Peran</label>
                    <select name="role_id" class="form-control" required>
                        @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->role_name ?? 'Role ' . $role->id }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="tx-semibold">Password Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak diubah">
                </div>
                <div class="form-group">
                    <label class="tx-semibold">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Sama seperti password baru">
                </div>
                <div class="d-flex justify-content-end pt-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill mr-2" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete User Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" role="dialog" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 24px;">
            <div class="modal-header border-0">
                <h5 class="modal-title tx-semibold" id="deleteUserModalLabel">Hapus Pengguna</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" id="deleteUserForm">
                @csrf
                @method('DELETE')
                <div class="modal-body pt-0">
                    <p class="tx-14 mb-0">Apakah Anda yakin ingin menghapus pengguna <strong id="deleteUserName">ini</strong>? Semua data terkait pengguna tetap tersimpan kecuali akun login.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(function() {
        const baseUserUrl = "{{ $baseUserUrl }}";

        $('#editUserModal').on('show.bs.modal', function(event) {
            const button = $(event.relatedTarget);
            const rawUser = button.attr('data-user');
            const user = rawUser ? JSON.parse(rawUser) : {};
            const modal = $(this);
            const form = modal.find('form');

            form.attr('action', `${baseUserUrl}/${user.id}`);
            form.find('input[name="name"]').val(user.name || '');
            form.find('input[name="email"]').val(user.email || '');
            form.find('input[name="phone_number"]').val(user.phone_number || '');
            form.find('input[name="date_of_birth"]').val(user.date_of_birth || '');
            form.find('select[name="role_id"]').val(user.role_id);
            form.find('input[name="password"]').val('');
            form.find('input[name="password_confirmation"]').val('');

            modal.find('#editUserModalLabel').text(`Edit ${user.name || 'Pengguna'}`);
        });

        $('#deleteUserModal').on('show.bs.modal', function(event) {
            const button = $(event.relatedTarget);
            const rawUser = button.attr('data-user');
            const user = rawUser ? JSON.parse(rawUser) : {};
            const modal = $(this);
            const form = modal.find('form');

            form.attr('action', `${baseUserUrl}/${user.id}`);
            modal.find('#deleteUserName').text(user.name || 'pengguna');
        });
    });
</script>
@endsection