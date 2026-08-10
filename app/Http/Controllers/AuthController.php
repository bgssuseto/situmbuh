<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::with(['role', 'puskesmas', 'mother'])->where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password yang Anda masukkan salah.'],
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Akun Anda belum aktif. Hubungi administrator.'],
            ]);
        }

        Auth::login($user);

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role ? $user->role->name : 'ibu',
                'puskesmas' => $user->puskesmas ? [
                    'id' => $user->puskesmas->id,
                    'name' => $user->puskesmas->name,
                    'code' => $user->puskesmas->code,
                ] : null,
                'mother_id' => $user->mother ? $user->mother->id : null,
            ]
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['success' => true, 'message' => 'Logout berhasil']);
    }

    public function user(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['user' => null]);
        }

        $user->load(['role', 'puskesmas', 'mother']);

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role ? $user->role->name : 'ibu',
                'puskesmas' => $user->puskesmas ? [
                    'id' => $user->puskesmas->id,
                    'name' => $user->puskesmas->name,
                    'code' => $user->puskesmas->code,
                ] : null,
                'mother_id' => $user->mother ? $user->mother->id : null,
            ]
        ]);
    }
}
