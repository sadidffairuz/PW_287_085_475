<?php
namespace App\Http\Middleware;
use App\Models\User;
use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
 public function handle(Request $request, Closure $next): Response
 {
  $header=$request->header('Authorization','');
  if(!preg_match('/^Bearer\s+(.+)$/i',$header,$matches)) return response()->json(['message'=>'Token Bearer wajib disertakan.'],401);
  try {
   $payload=JWT::decode($matches[1],new Key((string)config('jwt.secret'),'HS256'));
   if(($payload->exp ?? 0) < time()) return response()->json(['message'=>'Token kedaluwarsa. Silakan login kembali.'],401);
   $user=User::find($payload->sub ?? null);
   if(!$user) return response()->json(['message'=>'Pengguna pada token tidak ditemukan.'],401);
   $request->setUserResolver(fn()=>$user);
  } catch (\Throwable $e) { return response()->json(['message'=>'Token tidak valid atau kedaluwarsa.'],401); }
  return $next($request);
 }
}
