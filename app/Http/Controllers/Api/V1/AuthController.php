<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Auth\LoginAsGuestAction;
use App\Actions\Auth\LoginWithEmailAction;
use App\Actions\Auth\LoginWithGoogleAction;
use App\Actions\Auth\LogoutUserAction;
use App\Actions\Auth\RegisterUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\GoogleLoginRequest;
use App\Http\Requests\Auth\GuestLoginRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(RegisterRequest $request, RegisterUserAction $action): JsonResponse
    {
        $user = $action->execute($request->validated());

        return $this->respondWithToken($user, 'Cadastro realizado com sucesso.', 201);
    }

    public function login(LoginRequest $request, LoginWithEmailAction $action): JsonResponse
    {
        $user = $action->execute($request->string('email')->toString(), $request->string('password')->toString());

        return $this->respondWithToken($user, 'Login realizado com sucesso.');
    }

    public function google(GoogleLoginRequest $request, LoginWithGoogleAction $action): JsonResponse
    {
        $user = $action->execute($request->string('credential')->toString());

        return $this->respondWithToken($user, 'Login com Google realizado com sucesso.');
    }

    public function guest(GuestLoginRequest $request, LoginAsGuestAction $action): JsonResponse
    {
        $user = $action->execute($request->string('name')->toString(), $request);

        return $this->respondWithToken($user, 'Acesso visitante realizado com sucesso.');
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => new UserResource($request->user()),
        ]);
    }

    public function logout(Request $request, LogoutUserAction $action): JsonResponse
    {
        $action->execute($request->user());

        return response()->json([
            'message' => 'Logout realizado com sucesso.',
        ]);
    }

    private function respondWithToken($user, string $message, int $status = 200): JsonResponse
    {
        $token = $user->createToken('vue-client')->plainTextToken;

        return response()->json([
            'message' => $message,
            'token_type' => 'Bearer',
            'token' => $token,
            'user' => new UserResource($user),
        ], $status);
    }
}