<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        return redirect()->route('member.dashboard');
    }

    public function dashboard()
    {
        $user = auth()->user();

        $mainPromo = Promo::query()
            ->orderByDesc('is_active')
            ->orderByDesc('start_at')
            ->orderByDesc('created_at')
            ->first();

        $pointHistory = $user->pointTransactions()
            ->orderByDesc('transacted_at')
            ->limit(10)
            ->get();

        $data = [
            'active' => 'dashboard',
            'user' => $user,
            'mainPromo' => $mainPromo,
            'totalPoints' => $user->point_balance,
            'pointHistory' => $pointHistory,
        ];

        return view('member/dashboard', $data);
    }

    public function promo()
    {
        $data['active'] = 'promo';

        $promos = Promo::query()
            ->orderByDesc('is_active')
            ->orderByDesc('start_at')
            ->orderByDesc('created_at')
            ->get();

        $mainPromo = $promos->firstWhere('is_active', true) ?? $promos->first();

        $data['mainPromo'] = $mainPromo;
        $data['otherPromos'] = $promos->filter(function (Promo $promo) use ($mainPromo) {
            if (!$mainPromo) {
                return true;
            }

            return $promo->id !== $mainPromo->id;
        });

        return view('member/promo', $data);
    }

    public function profile()
    {
        $data['active'] = 'profile';
        return view('member/profile', $data);
    }

    public function editProfile()
    {
        $data['active'] = 'profile';
        return view('member/profile-edit', $data);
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

        return redirect()->route('member.profile')->with('status', 'Profil berhasil diperbarui!');
    }

    public function barcode()
    {
        $data = [
            'active' => 'dashboard',
            'user' => auth()->user(),
        ];

        return view('member/barcode', $data);
    }
}
