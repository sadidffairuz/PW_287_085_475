<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Booking extends Model { protected $fillable=['user_id','adventure_program_id','booking_code','booking_date','participants','total_price','status','notes']; protected function casts(): array {return ['booking_date'=>'date','participants'=>'integer','total_price'=>'integer'];} public function user(){return $this->belongsTo(User::class);} public function program(){return $this->belongsTo(AdventureProgram::class,'adventure_program_id');} }
