<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Destination extends Model { protected $fillable=['category_id','name','slug','region','location','description','image']; public function category(){return $this->belongsTo(Category::class);} public function programs(){return $this->hasMany(AdventureProgram::class);} }
