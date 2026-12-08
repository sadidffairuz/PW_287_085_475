<?php
namespace Database\Seeders;
use App\Models\{Category,Destination,Provider,AdventureProgram,User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
 public function run(): void
 {
  $map=['air'=>'Air & Sungai','alam'=>'Gunung & Alam','adrenalin'=>'Adrenalin & Adventure','budaya'=>'Budaya & Tradisi'];
  foreach($map as $slug=>$name) Category::updateOrCreate(['slug'=>$slug],['name'=>$name,'description'=>'Program petualangan kategori '.$name]);
  $provider=Provider::updateOrCreate(['name'=>'ExploreHub Adventure Partner'],['email'=>'partner@explorehub.test','phone'=>'081234567890','address'=>'Indonesia','description'=>'Mitra penyedia aktivitas petualangan ExploreHub']);
  $json=public_path('explorehub/assets/data/destinations.json');
  $items=json_decode(file_get_contents($json),true) ?: [];
  foreach($items as $item){
   $cat=Category::where('slug',$item['category'])->first() ?: Category::first();
   $destinationName=$item['location'];
   $destination=Destination::updateOrCreate(['slug'=>Str::slug($destinationName)],['category_id'=>$cat->id,'name'=>$destinationName,'region'=>$item['region'],'location'=>$item['location'],'description'=>$item['description'],'image'=>$item['image']]);
   AdventureProgram::updateOrCreate(['slug'=>Str::slug($item['title'])],['category_id'=>$cat->id,'destination_id'=>$destination->id,'provider_id'=>$provider->id,'title'=>$item['title'],'description'=>$item['description'],'price'=>$item['price'],'rating'=>$item['rating'],'reviews_count'=>$item['reviewsCount'],'duration'=>$item['duration'],'difficulty'=>$item['difficulty'],'status'=>'available','daily_quota'=>'10 slot / hari','image'=>null,'facilities'=>$item['facilities']]);
  }
  User::firstOrCreate(['email'=>'admin@explorehub.test'],['name'=>'ExploreHub Admin','password'=>'password','role'=>'admin','phone'=>'080000000000']);
  User::firstOrCreate(['email'=>'customer@explorehub.test'],['name'=>'Demo Customer','password'=>'password','role'=>'customer','phone'=>'081234567890']);
 }
}
