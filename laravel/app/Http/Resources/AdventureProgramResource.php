<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class AdventureProgramResource extends JsonResource
{
 public function toArray(Request $request): array {return ['id'=>$this->id,'title'=>$this->title,'slug'=>$this->slug,'description'=>$this->description,'price'=>$this->price,'formatted_price'=>$this->formatted_price,'rating'=>$this->rating,'reviews_count'=>$this->reviews_count,'duration'=>$this->duration,'difficulty'=>$this->difficulty,'status'=>$this->status,'daily_quota'=>$this->daily_quota,'image'=>$this->image,'image_url'=>$this->image?asset('storage/'.$this->image):null,'facilities'=>$this->facilities,'category'=>CategoryResource::make($this->whenLoaded('category')),'destination'=>DestinationResource::make($this->whenLoaded('destination')),'provider'=>ProviderResource::make($this->whenLoaded('provider')),'created_at'=>$this->created_at];}
}
