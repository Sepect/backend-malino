<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Requests\Api\Auth\RegisterManagerRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function registerManager(RegisterManagerRequest $request)
    {
        $result = $this->authService->registerManager($request->validated());

        return response()->json([
            'message' => 'Registrasi pengelola berhasil',
            'data' => $result
        ], 201);
    }

    public function registerTourist(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|string|min:8',
            'no_telepon'   => 'nullable|string|max:20',
            'kota_asal'    => 'nullable|string|max:100',
            'nik_ktp'      => 'nullable|string|max:16',
            'foto_ktp'     => 'nullable|file|mimes:jpg,jpeg,png|max:5120',
        ]);

        $result = $this->authService->registerTourist($request);

        return response()->json([
            'message' => 'Registrasi wisatawan berhasil',
            'data'    => $result,
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $result = $this->authService->login($request->validated());

        return response()->json([
            'message' => 'Login berhasil',
            'data' => $result
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil'
        ]);
    }
}
