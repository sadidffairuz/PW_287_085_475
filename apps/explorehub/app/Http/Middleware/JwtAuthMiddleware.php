<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;

/**
 * ExploreHub — Pertemuan 11 (Sprint 09): JWT Auth Middleware
 *
 * Task 02: Melindungi endpoint REST API (/api/programs) menggunakan Bearer JWT.
 * - Tanpa token        -> 401 {"message": "Unauthorized"}
 * - Token tidak valid  -> 401 {"message": "Token is invalid."}
 * - Token kedaluwarsa  -> 401 {"message": "Token has expired."}
 * - Token valid        -> Lanjut ke Controller
 */
class JwtAuthMiddleware
{
    public function __construct(private JwtService $jwt)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 401);
        }

        try {
            $payload = $this->jwt->decode($token);
        } catch (InvalidArgumentException) {
            return response()->json([
                'message' => 'Token is invalid.',
            ], 401);
        } catch (RuntimeException) {
            return response()->json([
                'message' => 'Token has expired.',
            ], 401);
        }

        $userId = $payload['sub'] ?? null;
        $user = $userId ? User::find($userId) : null;

        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 401);
        }

        Auth::setUser($user);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
