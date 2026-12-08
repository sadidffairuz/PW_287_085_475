<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
 private function token(User $user): string { $now=time(); return JWT::encode(['iss'=>config('app.url'),'sub'=>$user->id,'iat'=>$now,'exp'=>$now+((int)config('jwt.ttl',120)*60)],(string)config('jwt.secret'),'HS256'); }
 public function register(Request $request){$data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email|max:190|unique:users,email','password'=>'required|string|min:8|confirmed','phone'=>'nullable|string|max:30']);$user=User::create($data);return response()->json(['message'=>'Registrasi berhasil.','user'=>$user,'token'=>$this->token($user),'token_type'=>'Bearer'],201);}
 public function login(Request $request){$data=$request->validate(['email'=>'required|email','password'=>'required|string']);$user=User::where('email',$data['email'])->first();if(!$user||!Hash::check($data['password'],$user->password)) return response()->json(['message'=>'Email atau password salah.'],401);return response()->json(['message'=>'Login berhasil.','user'=>$user,'token'=>$this->token($user),'token_type'=>'Bearer','expires_in'=>config('jwt.ttl')*60]);}
 public function me(Request $request){return response()->json(['user'=>$request->user()]);}
 public function logout(){return response()->json(['message'=>'Logout berhasil. Hapus token Bearer dari sisi client.']);}
}
