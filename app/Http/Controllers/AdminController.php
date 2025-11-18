<?php

namespace App\Http\Controllers;

use App\Models\PointSetting;
use App\Models\Promo;
use App\Models\Role;
use App\Models\User;
use App\Models\UserPoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Collection;

class AdminController extends Controller
{
    /**
     * Cached managed roles for the current request.
     *
     * @var Collection<int, Role>|null
     */
    protected ?Collection $cachedManagedRoles = null;

    public function index()
    {
        $managedRoles = $this->managedRoles();
        $roleIds = $managedRoles->pluck('id');
        $roleIdByName = $managedRoles->mapWithKeys(function (Role $role) {
            return [strtolower($role->role_name ?? '') => $role->id];
        });

        $roleCounts = User::query()
            ->select('role_id', DB::raw('count(*) as total'))
            ->whereIn('role_id', $roleIds)
            ->groupBy('role_id')
            ->pluck('total', 'role_id');

        $adminRoleId = $roleIdByName->get('admin');
        $cashierRoleId = $roleIdByName->get('cashier');
        $memberRoleId = $roleIdByName->get('member');

        $stats = [
            'total_admin' => (int) ($adminRoleId ? $roleCounts->get($adminRoleId, 0) : 0),
            'total_cashier' => (int) ($cashierRoleId ? $roleCounts->get($cashierRoleId, 0) : 0),
            'total_member' => (int) ($memberRoleId ? $roleCounts->get($memberRoleId, 0) : 0),
        ];

        $memberPointBase = UserPoint::query()->with(['user:id,name,role_id']);

        if ($memberRoleId) {
            $memberPointBase->whereHas('user', function ($query) use ($memberRoleId) {
                $query->where('role_id', $memberRoleId);
            });
        }

        $recentPointHistory = (clone $memberPointBase)
            ->orderByDesc('transacted_at')
            ->limit(8)
            ->get();

        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        $memberPointStats = [
            'circulating' => (int) (clone $memberPointBase)->sum('net_points'),
            'earned_month' => (int) (clone $memberPointBase)->credits()->whereBetween('transacted_at', [$startOfMonth, $endOfMonth])->sum('points'),
            'redeemed_month' => (int) (clone $memberPointBase)->debits()->whereBetween('transacted_at', [$startOfMonth, $endOfMonth])->sum('points'),
        ];

        $topMembers = collect();

        if ($memberRoleId) {
            $topMembers = User::query()
                ->where('role_id', $memberRoleId)
                ->withSum('pointTransactions as point_balance', 'net_points')
                ->orderByDesc('point_balance')
                ->limit(5)
                ->get();
        }

        $statCards = [
            [
                'label' => 'Total Admin',
                'value' => $stats['total_admin'],
                'hint' => 'Pengelola utama sistem',
                'icon' => 'fe-shield',
                'accent' => 'bg-primary',
            ],
            [
                'label' => 'Total Cashier',
                'value' => $stats['total_cashier'],
                'hint' => 'Tim operasional kasir',
                'icon' => 'fe-briefcase',
                'accent' => 'bg-teal',
            ],
            [
                'label' => 'Total Member',
                'value' => $stats['total_member'],
                'hint' => 'Pengunjung terdaftar',
                'icon' => 'fe-users',
                'accent' => 'bg-purple',
            ],
        ];

        $quickActions = [
            ['icon' => 'fe-user-plus', 'label' => 'Kelola Pengguna', 'url' => route('admin.user')],
            ['icon' => 'fe-gift', 'label' => 'Atur Promo', 'url' => route('admin.promo')],
            ['icon' => 'fe-sliders', 'label' => 'Pengaturan Point', 'url' => route('admin.point')],
        ];

        return view('admin/dashboard', [
            'active' => 'dashboard',
            'stats' => $stats,
            'statCards' => $statCards,
            'quickActions' => $quickActions,
            'memberPointStats' => $memberPointStats,
            'recentPointHistory' => $recentPointHistory,
            'topMembers' => $topMembers,
        ]);
    }
    public function user(Request $request)
    {
        $managedRoles = $this->managedRoles();
        $roleIds = $managedRoles->pluck('id');
        $searchTerm = trim((string) $request->input('search', ''));

        $usersQuery = User::query()
            ->whereIn('role_id', $roleIds)
            ->with(['role'])
            ->withSum('pointTransactions as point_balance', 'net_points')
            ->with(['pointTransactions' => function ($query) {
                $query->latest()->limit(5);
            }])
            ->orderBy('name');

        if ($searchTerm !== '') {
            $usersQuery->where(function ($query) use ($searchTerm) {
                $query->where('name', 'like', '%' . $searchTerm . '%')
                    ->orWhere('email', 'like', '%' . $searchTerm . '%')
                    ->orWhere('phone_number', 'like', '%' . $searchTerm . '%');
            });
        }

        $users = $usersQuery->get();
        $groupedUsers = $users->groupBy('role_id');

        $roleStats = $managedRoles->mapWithKeys(function (Role $role) use ($groupedUsers) {
            $collection = $groupedUsers->get($role->id, collect());

            return [$role->id => [
                'count' => $collection->count(),
                'points' => (int) $collection->sum('point_balance'),
            ]];
        });

        return view('admin/user', [
            'active' => 'user',
            'roles' => $managedRoles,
            'usersByRole' => $groupedUsers,
            'roleStats' => $roleStats,
            'searchTerm' => $searchTerm,
            'summary' => [
                'total_users' => $users->count(),
                'total_points' => (int) $users->sum('point_balance'),
            ],
        ]);
    }

    public function storeUser(Request $request)
    {
        $validated = $this->validateManagedUser($request);

        $password = Hash::make($validated['password']);
        unset($validated['password']);

        if (array_key_exists('date_of_birth', $validated) && empty($validated['date_of_birth'])) {
            $validated['date_of_birth'] = null;
        }

        if (array_key_exists('phone_number', $validated) && empty($validated['phone_number'])) {
            $validated['phone_number'] = null;
        }

        DB::transaction(function () use ($validated, $password) {
            $user = new User($validated);
            $user->password = $password;
            $user->save();
        });

        return redirect()->route('admin.user')->with('status', 'Pengguna baru berhasil dibuat!');
    }

    public function updateUser(Request $request, User $user)
    {
        $this->ensureManagedUser($user);

        $validated = $this->validateManagedUser($request, $user);

        $newPassword = $validated['password'] ?? null;
        unset($validated['password']);

        if (array_key_exists('date_of_birth', $validated) && empty($validated['date_of_birth'])) {
            $validated['date_of_birth'] = null;
        }

        if (array_key_exists('phone_number', $validated) && empty($validated['phone_number'])) {
            $validated['phone_number'] = null;
        }

        DB::transaction(function () use ($user, $validated, $newPassword) {
            $user->fill($validated);

            if (!empty($newPassword)) {
                $user->password = Hash::make($newPassword);
            }

            $user->save();
        });

        return redirect()->route('admin.user')->with('status', 'Data pengguna berhasil diperbarui!');
    }

    public function destroyUser(Request $request, User $user)
    {
        $this->ensureManagedUser($user);

        if ($user->is($request->user())) {
            return redirect()->route('admin.user')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        DB::transaction(function () use ($user) {
            $user->delete();
        });

        return redirect()->route('admin.user')->with('status', 'Pengguna berhasil dihapus.');
    }
    public function promo()
    {
        $data['active'] = 'promo';
        $promos = Promo::query()
            ->orderByDesc('is_active')
            ->orderByDesc('start_at')
            ->orderByDesc('created_at')
            ->get();

        $data['promos'] = $promos;
        $data['mainPromoId'] = $promos->firstWhere('is_active', true)?->id;

        return view('admin/promo', $data);
    }

    public function storePromo(Request $request)
    {
        $validated = $this->validatePromo($request);
        $validated['is_active'] = !empty($validated['is_active']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('promos', 'public');
        }

        DB::transaction(function () use (&$validated) {
            if (!empty($validated['is_active']) && $validated['is_active']) {
                Promo::query()->update(['is_active' => false]);
            } elseif (!Promo::query()->where('is_active', true)->exists()) {
                $validated['is_active'] = true;
            }

            Promo::query()->create($validated);
        });

        return redirect()->route('admin.promo')->with('status', 'Promo berhasil dibuat!');
    }

    public function updatePromo(Request $request, Promo $promo)
    {
        $validated = $this->validatePromo($request, $promo->id);
        $validated['is_active'] = !empty($validated['is_active']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('promos', 'public');
            if ($promo->image) {
                Storage::disk('public')->delete($promo->image);
            }
        }

        DB::transaction(function () use (&$validated, $promo) {
            if (!empty($validated['is_active']) && $validated['is_active']) {
                Promo::query()->where('id', '!=', $promo->id)->update(['is_active' => false]);
            } elseif ($promo->is_active && empty($validated['is_active'])) {
                $fallback = Promo::query()->where('id', '!=', $promo->id)->orderByDesc('start_at')->orderByDesc('created_at')->first();
                if ($fallback) {
                    $fallback->update(['is_active' => true]);
                } else {
                    $validated['is_active'] = true;
                }
            }

            $promo->update($validated);
        });

        return redirect()->route('admin.promo')->with('status', 'Promo berhasil diperbarui!');
    }

    public function destroyPromo(Promo $promo)
    {
        DB::transaction(function () use ($promo) {
            $wasMain = $promo->is_active;

            if ($promo->image) {
                Storage::disk('public')->delete($promo->image);
            }

            $promo->delete();

            if ($wasMain) {
                $fallback = Promo::query()->orderByDesc('start_at')->orderByDesc('created_at')->first();
                if ($fallback) {
                    $fallback->update(['is_active' => true]);
                }
            }
        });

        return redirect()->route('admin.promo')->with('status', 'Promo berhasil dihapus!');
    }

    public function setMainPromo(Promo $promo)
    {
        DB::transaction(function () use ($promo) {
            Promo::query()->where('id', '!=', $promo->id)->update(['is_active' => false]);
            $promo->update(['is_active' => true]);
        });

        return redirect()->route('admin.promo')->with('status', 'Promo utama diperbarui.');
    }

    protected function validatePromo(Request $request, ?int $promoId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'start_at' => ['nullable', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    protected function managedRoles(): Collection
    {
        if ($this->cachedManagedRoles === null) {
            $fallbackRoles = collect([
                1 => 'Admin',
                2 => 'Cashier',
                3 => 'Member',
            ]);

            $roles = Role::query()
                ->whereIn('role_name', $fallbackRoles->values())
                ->orWhereIn('id', $fallbackRoles->keys())
                ->orderBy('role_name')
                ->get()
                ->keyBy('id');

            $this->cachedManagedRoles = $fallbackRoles->map(function (string $label, int $id) use ($roles) {
                if ($roles->has($id)) {
                    $role = $roles->get($id);
                    if (empty($role->role_name)) {
                        $role->role_name = $label;
                    }
                    return $role;
                }

                $role = new Role([
                    'role_name' => $label,
                    'role_description' => null,
                ]);
                $role->setAttribute('id', $id);

                return $role;
            })->values();
        }

        return $this->cachedManagedRoles;
    }

    protected function managedRoleIds(): array
    {
        return $this->managedRoles()->pluck('id')->all();
    }

    protected function validateManagedUser(Request $request, ?User $user = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date'],
            'role_id' => ['required', Rule::in($this->managedRoleIds())],
        ];

        if ($user) {
            $rules['password'] = ['nullable', 'confirmed', 'min:5'];
        } else {
            $rules['password'] = ['required', 'confirmed', 'min:5'];
        }

        return $request->validate($rules);
    }

    protected function ensureManagedUser(User $user): void
    {
        if (!in_array($user->role_id, $this->managedRoleIds(), true)) {
            abort(404);
        }
    }
    public function point()
    {
        $data['active'] = 'point';
        $setting = PointSetting::query()->first();

        if (!$setting) {
            $setting = new PointSetting([
                'amount_per_point' => 20000,
                'points_rewarded' => 10,
            ]);
        }

        $data['setting'] = $setting;
        $data['activePreviewAmount'] = 100000;
        $data['lastUpdatedBy'] = optional($setting->updatedBy)->name;

        return view('admin/point', $data);
    }

    public function updatePoint(Request $request)
    {
        $validated = $request->validate([
            'amount_per_point' => ['required', 'integer', 'min:1000'],
            'points_rewarded' => ['required', 'integer', 'min:1'],
        ]);

        $setting = PointSetting::query()->first();

        if (!$setting) {
            $setting = new PointSetting();
        }

        $setting->fill($validated);
        $setting->updated_by = Auth::id();
        $setting->save();

        return redirect()->route('admin.point')->with('status', 'Pengaturan point berhasil diperbarui!');
    }
    public function profile()
    {
        $data['active'] = 'profile';
        return view('admin/profile', $data);
    }
    public function editProfile()
    {
        $data['active'] = 'profile';
        return view('admin/profile-edit', $data);
    }
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date'],
            'password' => ['nullable', 'confirmed', 'min:5'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone_number = $validated['phone_number'] ?? null;
        $user->date_of_birth = $validated['date_of_birth'] ?? null;

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.profile')->with('status', 'Profil berhasil diperbarui!');
    }
}
