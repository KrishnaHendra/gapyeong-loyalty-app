<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth/login');
    }
    public function loginHandler(Request $req)
    {
        if (!Auth::attempt(['email' => $req->email, 'password' => $req->password])) {
            return response()->json([
                'success' => false,
                'message' => 'Email or password you entered is incorrect!'
            ]);
        } else {
            $user = Auth::user();
            return response()->json([
                'success' => true,
                'message' => 'Login successfully!',
                'user' => $user
            ]);
        }
    }
    public function register()
    {
        return view('auth/register');
    }
    public function registerHandler(Request $req)
    {
        $checkUser = User::where('email', $req->email)->first();
        if ($checkUser) {
            return response()->json([
                "status" => false,
                "message" => "Email already registered, please use another email!"
            ]);
        }

        $user = User::create([
            'name' => $req->name,
            'phone_number' => $req->phone,
            'date_of_birth' => $req->dob,
            'role_id' => 3,
            'email' => $req->email,
            'password' => Hash::make($req->password),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if ($user) {
            return response()->json([
                "status" => true,
                "message" => "Registrasion successfully!",
                "user" => $user
            ]);
        }

        return response()->json([
            "status" => true,
            "message" => "Registration error!",
        ]);
    }
    public function logoutHandler()
    {
        auth()->logout();
        session()->flash('message', 'You Have Been Logged Out');
        return redirect('/login');
    }
}
