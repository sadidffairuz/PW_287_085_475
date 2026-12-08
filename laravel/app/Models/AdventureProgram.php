<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdventureProgram extends Model
{
 protected $fillable=['category_id','destination_id','provider_id','title','slug','description','price','rating','reviews_count','duration','difficulty','status','daily_quota','image','facilities'];
 protected function casts(): array { return ['price'=>'integer','rating'=>'decimal:2','reviews_count'=>'integer','facilities'=>'array']; }
 public function category(){return $this->belongsTo(Category::class);} public function destination(){return $this->belongsTo(Destination::class);} public function provider(){return $this->belongsTo(Provider::class);} public function bookings(){return $this->hasMany(Booking::class);}
 public function getFormattedPriceAttribute(): string { return 'Rp '.number_format($this->price,0,',','.'); }
 public function scopeAvailable($query){return $query->where('status','available');}
}
