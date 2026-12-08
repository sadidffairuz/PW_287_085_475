<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class DestinationResource extends JsonResource {public function toArray($request):array{return ['id'=>$this->id,'name'=>$this->name,'slug'=>$this->slug,'region'=>$this->region,'location'=>$this->location,'description'=>$this->description,'image'=>$this->image,'category'=>CategoryResource::make($this->whenLoaded('category'))];}}
