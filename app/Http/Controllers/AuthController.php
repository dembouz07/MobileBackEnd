<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    /**
     * POST /api/auth/register
     */
    public function register(RegisterRequest $request)
    {
        return $this->authService->register($request->validated());
    }

    /**
     * POST /api/auth/login
     */
    public function login(LoginRequest $request)
    {
        return $this->authService->login($request->validated());
    }

    /**
     * POST /api/auth/logout
     */
    public function logout()
    {
        return $this->authService->logout();
    }

    /**
     * GET /api/auth/me
     */
    public function me()
    {
        return $this->authService->me();
    }

    public function index()
    {
        return $this->authService->getAll();
    }

    public function show($id)
    {
        return $this->authService->show($id);
    }

    public function update(Request $request, $id)
    {
        return $this->authService->update($request->all(), $id);
    }

    public function destroy($id)
    {
        return $this->authService->destroy($id);
    }
}
