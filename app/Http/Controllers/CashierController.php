<?php

namespace App\Http\Controllers;

use App\Models\PointSetting;
use App\Models\User;
use App\Models\UserPoint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CashierController extends Controller
{
    public function index()
    {
        $cashier = auth()->user();

        $handledQuery = UserPoint::query()->handledBy($cashier->id);

        $today = now()->startOfDay();
        $todayHandledQuery = (clone $handledQuery)->where('transacted_at', '>=', $today);

        $handledTransactions = (clone $handledQuery)
            ->with(['user:id,name'])
            ->orderByDesc('transacted_at')
            ->limit(10)
            ->get();

        $data = [
            'active' => 'dashboard',
            'cashier' => $cashier,
            'handledTransactions' => $handledTransactions,
            'todayHandledCount' => (clone $todayHandledQuery)->count(),
            'todayNetPoints' => (clone $todayHandledQuery)->sum('net_points'),
        ];

        return view('cashier/dashboard', $data);
    }
    public function profile()
    {
        $data['active'] = 'profile';
        return view('cashier/profile', $data);
    }

    public function editProfile()
    {
        $data['active'] = 'profile';
        return view('cashier/profile-edit', $data);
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

        return redirect()->route('cashier.profile')->with('status', 'Profil berhasil diperbarui!');
    }

    public function scan()
    {
        $data = [
            'active' => 'dashboard',
            'cashier' => auth()->user(),
            'pointSetting' => PointSetting::query()->first(),
        ];

        return view('cashier/scan', $data);
    }

    public function lookupMember(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'identifier' => ['required', 'string', 'max:255'],
        ]);

        $userId = trim($payload['identifier']);

        if (!is_numeric($userId)) {
            throw ValidationException::withMessages([
                'identifier' => 'QR code tidak valid. Pastikan menggunakan barcode bawaan aplikasi member.',
            ]);
        }

        /** @var User|null $member */
        $member = User::query()
            ->withCount(['pointTransactions as total_transactions'])
            ->find((int) $userId);

        if (!$member || (int) $member->role_id !== 3) {
            throw ValidationException::withMessages([
                'identifier' => 'Member tidak ditemukan atau bukan pengguna member yang valid.',
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $member->id,
                'name' => $member->name,
                'email' => $member->email,
                'phone' => $member->phone_number,
                'point_balance' => $member->point_balance,
                'total_transactions' => $member->total_transactions,
            ],
        ]);
    }

    public function storeTransaction(Request $request): JsonResponse|RedirectResponse
    {
        $payload = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'type' => ['required', 'in:credit,debit'],
            'amount' => ['nullable', 'integer', 'min:0'],
            'points' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        /** @var User $cashier */
        $cashier = auth()->user();

        /** @var User $member */
        $member = User::query()->findOrFail($payload['user_id']);

        if ((int) $member->role_id !== 3) {
            throw ValidationException::withMessages([
                'user_id' => 'Hanya member yang dapat diproses poinnya.',
            ]);
        }

        $type = $payload['type'];
        $pointsToApply = 0;
        $amount = (int) ($payload['amount'] ?? 0);
        $notes = $payload['notes'] ?? null;

        if ($type === 'credit') {
            $setting = PointSetting::query()->first();

            if (!$setting) {
                throw ValidationException::withMessages([
                    'type' => 'Pengaturan poin belum tersedia. Hubungi admin terlebih dahulu.',
                ]);
            }

            if ($amount <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal transaksi harus diisi untuk penambahan poin.',
                ]);
            }

            $pointsToApply = $setting->calculatePoints($amount);

            if ($pointsToApply <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal transaksi belum memenuhi minimal untuk mendapatkan poin.',
                ]);
            }
        } else {
            $pointsToApply = (int) ($payload['points'] ?? 0);

            if ($pointsToApply <= 0) {
                throw ValidationException::withMessages([
                    'points' => 'Masukkan jumlah poin yang ingin dikurangi.',
                ]);
            }

            if ($pointsToApply > $member->point_balance) {
                throw ValidationException::withMessages([
                    'points' => 'Poin member tidak mencukupi untuk dikurangi sebanyak itu.',
                ]);
            }
        }

        $transaction = DB::transaction(function () use ($cashier, $member, $type, $pointsToApply, $amount, $notes) {
            $payload = [
                'user_id' => $member->id,
                'handled_by' => $cashier->id,
                'direction' => $type,
                'points' => $pointsToApply,
                'label' => $type === 'credit'
                    ? 'Penambahan poin oleh kasir'
                    : 'Pengurangan poin oleh kasir',
                'reference_type' => 'cashier_manual',
                'reference_id' => $cashier->id,
                'notes' => $notes ?? $this->generateDefaultNotes($cashier, $type, $amount, $pointsToApply),
            ];

            if ($type === 'credit') {
                $payload['notes'] = $notes ?? sprintf(
                    'Transaksi sebesar Rp%s menghasilkan %d poin',
                    number_format($amount, 0, ',', '.'),
                    $pointsToApply
                );
            }

            return UserPoint::query()->create($payload);
        });

        $message = $type === 'credit'
            ? sprintf('Berhasil menambahkan %d poin untuk %s.', $transaction->points, $member->name)
            : sprintf('Berhasil mengurangi %d poin dari %s.', $transaction->points, $member->name);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'transaction_id' => $transaction->id,
                    'member' => [
                        'id' => $member->id,
                        'name' => $member->name,
                        'point_balance' => $member->fresh()->point_balance,
                    ],
                ],
            ]);
        }

        return redirect()
            ->back()
            ->with('status', $message);
    }

    protected function generateDefaultNotes(User $cashier, string $type, int $amount, int $pointsToApply): string
    {
        if ($type === 'credit') {
            return sprintf(
                'Penambahan oleh %s untuk transaksi Rp%s (%d poin).',
                $cashier->name,
                number_format($amount, 0, ',', '.'),
                $pointsToApply
            );
        }

        return sprintf(
            'Pengurangan oleh %s sebanyak %d poin.',
            $cashier->name,
            $pointsToApply
        );
    }
}
