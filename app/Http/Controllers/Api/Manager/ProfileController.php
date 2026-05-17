<?php

namespace App\Http\Controllers\Api\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Manager\UpdateBankInfoRequest;
use App\Http\Requests\Api\Manager\UpdatePasswordRequest;
use App\Http\Requests\Api\Manager\UpdateProfileRequest;
use App\Services\Manager\ProfileService;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    protected $profileService;

    public function __construct(ProfileService $profileService)
    {
        $this->profileService = $profileService;
    }

    public function show(Request $request)
    {
        return response()->json([
            'data' => $request->user()->load('manager')
        ]);
    }

    public function update(UpdateProfileRequest $request)
    {
        $updatedUser = $this->profileService->updateProfile($request->user(), $request->validated());

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'data' => $updatedUser
        ]);
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        $this->profileService->updatePassword($request->user(), $request->validated());

        return response()->json([
            'message' => 'Kata sandi berhasil diperbarui'
        ]);
    }

    public function updateBankInfo(UpdateBankInfoRequest $request)
    {
        $updatedManager = $this->profileService->updateBankInfo($request->user(), $request->validated());

        return response()->json([
            'message' => 'Informasi rekening bank berhasil diperbarui',
            'data' => $updatedManager
        ]);
    }
}
