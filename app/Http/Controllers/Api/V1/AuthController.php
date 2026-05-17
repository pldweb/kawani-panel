<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password tidak valid.'],
            ]);
        }

        if (! $user->is_active) {
            return ApiResponse::error('Akun tidak aktif.', [], 403);
        }

        $user->forceFill(['last_login_at' => now()])->save();

        $user->load('roles', 'employee');
        $userData = $user->toArray();
        $userData['all_permissions'] = $user->getAllPermissions()->pluck('name');

        return ApiResponse::success([
            'user' => $userData,
            'token' => $user->createToken($credentials['device_name'] ?? 'nuxt-client')->plainTextToken,
            'token_type' => 'Bearer',
        ], 'Login berhasil.');
    }

    public function me(Request $request)
    {
        $user = $request->user()->load('roles', 'employee');
        $userData = $user->toArray();
        $userData['all_permissions'] = $user->getAllPermissions()->pluck('name');

        return ApiResponse::success($userData);
    }

    public function refresh(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return ApiResponse::success([
            'token' => $request->user()->createToken('nuxt-client')->plainTextToken,
            'token_type' => 'Bearer',
        ], 'Token diperbarui.');
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return ApiResponse::success(null, 'Logout berhasil.');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        Password::sendResetLink($request->only('email'));

        return ApiResponse::success(null, 'Instruksi reset password telah dikirim jika email terdaftar.');
    }

    public function resetPassword(Request $request)
    {
        return ApiResponse::success(null, 'Endpoint reset password siap dihubungkan dengan flow email.');
    }
}
