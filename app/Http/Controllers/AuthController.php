<?php

namespace App\Http\Controllers;

use App\Actions\Auth\ForgotPasswordAction;
use App\Actions\Auth\GetProfileAction;
use App\Actions\Auth\LoginAction;
use App\Actions\Auth\RegisterUserAction;
use App\Actions\Auth\ResetPasswordAction;
use App\Actions\Auth\SendVerificationEmailAction;
use App\Actions\Auth\UpdateProfileAction;
use App\Actions\Auth\VerifyEmailAction;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Http\Requests\Auth\SendVerificationEmailRequest;
use App\Http\Requests\Auth\UpdateUserRequest;
use App\Http\Resources\LoginResource;
use App\Http\Resources\VerifyEmailResource;
use App\Http\Traits\ApiResponseTrait;
use App\Services\FileStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController
{
    use ApiResponseTrait;

    public function __construct(
        private RegisterUserAction $registerUserAction,
        private LoginAction $loginAction,
        private SendVerificationEmailAction $sendVerificationEmailAction,
        private VerifyEmailAction $verifyEmailAction,
        private ForgotPasswordAction $forgotPasswordAction,
        private ResetPasswordAction $resetPasswordAction,
        private GetProfileAction $getProfileAction,
        private UpdateProfileAction $updateProfileAction,
        private FileStorageService $fileStorageService,
    ) {}

    public function register(RegisterUserRequest $request): JsonResponse
    {
        $data = $request->validated();

        $profilePath = '';
        if ($request->hasFile('profile_img')) {
            $this->fileStorageService->begin();
            try {
                $profilePath = $this->fileStorageService->uploadFile(
                    $request->file('profile_img'),
                    'profiles',
                    disk: config('filesystems.profile_disk', 'public')
                );
            } catch (\Throwable $e) {
                $this->fileStorageService->rollback();
                throw $e;
            }
            $this->fileStorageService->commit();
        }

        $result = $this->registerUserAction->execute($data, $profilePath);

        return $this->successResponse('berhasil mendaftarkan user', $result);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $data = $request->validated();

        $result = $this->loginAction->execute($data['email'], $data['password']);

        return $this->successResponse('berhasil login', new LoginResource($result));
    }

    public function sendVerificationEmail(SendVerificationEmailRequest $request): JsonResponse
    {
        $data = $request->validated();

        $result = $this->sendVerificationEmailAction->execute($data['email']);

        return $this->successResponse($result['message']);
    }

    public function verifyEmail(Request $request): JsonResponse
    {
        if (!$request->hasValidSignature()) {
            return $this->errorResponse('failed to process request', 'token tidak valid atau kadaluarsa', 400);
        }

        $userId = $request->query('id');

        $result = $this->verifyEmailAction->execute($userId);

        return $this->successResponse('berhasil verifikasi email', new VerifyEmailResource($result));
    }

    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $data = $request->validated();

        $result = $this->forgotPasswordAction->execute($data['email']);

        return $this->successResponse($result['message']);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        if (!$request->hasValidSignature()) {
            return $this->errorResponse('failed to process request', 'token tidak valid atau kadaluarsa', 400);
        }

        $userId = $request->query('id');
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:6'],
        ]);

        $result = $this->resetPasswordAction->execute($userId, $validated['password']);

        return $this->successResponse('berhasil reset password');
    }

    public function me(Request $request): JsonResponse
    {
        $result = $this->getProfileAction->execute($request->user()->id);

        return $this->successResponse('berhasil mendapat profile', $result);
    }

    public function update(UpdateUserRequest $request): JsonResponse
    {
        $data = $request->validated();

        $profilePath = '';
        if ($request->hasFile('profile_img')) {
            $this->fileStorageService->begin();
            try {
                $profilePath = $this->fileStorageService->uploadFile(
                    $request->file('profile_img'),
                    'profiles',
                    disk: config('filesystems.profile_disk', 'public')
                );
            } catch (\Throwable $e) {
                $this->fileStorageService->rollback();
                throw $e;
            }
            $this->fileStorageService->commit();
        }

        $result = $this->updateProfileAction->execute($request->user()->id, $data, $profilePath);

        return $this->successResponse('berhasil mengupdate profile', $result);
    }
}