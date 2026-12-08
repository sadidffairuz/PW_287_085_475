<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\AdventureProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class BookingController extends Controller
{
 public function index(Request $r){$q=Booking::with(['program','user']);if($r->user()->role!=='admin')$q->where('user_id',$r->user()->id);return response()->json(['data'=>$q->latest()->paginate(15)]);}
 public function show(Request $r,string $id){$q=Booking::with(['program','user']);if($r->user()->role!=='admin')$q->where('user_id',$r->user()->id);return response()->json(['data'=>$q->findOrFail($id)]);}
 public function store(Request $r){$d=$r->validate(['adventure_program_id'=>'required|exists:adventure_programs,id','booking_date'=>'required|date|after_or_equal:today','participants'=>'required|integer|min:1|max:30','notes'=>'nullable|string|max:1000']);$p=AdventureProgram::findOrFail($d['adventure_program_id']);$d['user_id']=$r->user()->id;$d['booking_code']='EH-'.strtoupper(Str::random(8));$d['total_price']=$p->price*$d['participants'];$d['status']='pending';$b=Booking::create($d);return response()->json(['message'=>'Booking berhasil dibuat.','data'=>$b->load('program')],201);}
 public function update(Request $r,string $id){$b=Booking::findOrFail($id);abort_unless($r->user()->role==='admin'||$b->user_id===$r->user()->id,403);$d=$r->validate(['status'=>'sometimes|in:pending,confirmed,cancelled,completed','booking_date'=>'sometimes|date|after_or_equal:today','participants'=>'sometimes|integer|min:1|max:30','notes'=>'nullable|string|max:1000']);if(isset($d['participants']))$d['total_price']=$b->program->price*$d['participants'];$b->update($d);return response()->json(['message'=>'Booking diperbarui.','data'=>$b->fresh('program')]);}
 public function destroy(Request $r,string $id){$b=Booking::findOrFail($id);abort_unless($r->user()->role==='admin'||$b->user_id===$r->user()->id,403);$b->delete();return response()->json(['message'=>'Booking dihapus.']);}
}
