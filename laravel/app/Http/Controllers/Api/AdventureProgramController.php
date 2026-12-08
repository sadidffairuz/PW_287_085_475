<?php
namespace App\Http\Controllers\Api;
use App\Models\AdventureProgram;
use App\Http\Resources\AdventureProgramResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdventureProgramController extends ResourceController
{
 protected string $model=AdventureProgram::class; protected array $with=['category','destination','provider'];
 protected array $rules=['category_id'=>'required|exists:categories,id','destination_id'=>'required|exists:destinations,id','provider_id'=>'nullable|exists:providers,id','title'=>'required|string|max:180','slug'=>'required|string|max:200|unique:adventure_programs,slug','description'=>'required|string','price'=>'required|integer|min:0','rating'=>'nullable|numeric|min:0|max:5','reviews_count'=>'nullable|integer|min:0','duration'=>'required|string|max:80','difficulty'=>'required|string|max:80','status'=>'nullable|in:available,limited,full,inactive','daily_quota'=>'nullable|string|max:80','facilities'=>'nullable|array','facilities.*'=>'string|max:160'];
 public function index(){return AdventureProgramResource::collection(AdventureProgram::with($this->with)->latest()->paginate(15));}
 public function show(string $id){return new AdventureProgramResource(AdventureProgram::with($this->with)->findOrFail($id));}
 public function store(Request $request){$data=$request->validate($this->rules+['image'=>'required|image|mimes:jpg,jpeg,png,webp|max:2048']);if($request->hasFile('image'))$data['image']=$request->file('image')->store('programs','public');$item=AdventureProgram::create($data);return response()->json(['message'=>'Program berhasil ditambahkan.','data'=>$item->load($this->with)],201);}
 public function update(Request $request,string $id){$item=AdventureProgram::findOrFail($id);$rules=[];foreach($this->rules as $key=>$rule){$rules[$key]=str_replace('required|','sometimes|', $rule);$rules[$key]=str_replace('|unique:adventure_programs,slug','|unique:adventure_programs,slug,'.$id,$rules[$key]);}$rules['image']='sometimes|required|image|mimes:jpg,jpeg,png,webp|max:2048';$data=$request->validate($rules);if($request->hasFile('image')){if($item->image)Storage::disk('public')->delete($item->image);$data['image']=$request->file('image')->store('programs','public');}$item->update($data);return response()->json(['message'=>'Program berhasil diperbarui.','data'=>$item->fresh()->load($this->with)]);}
 public function destroy(string $id){$item=AdventureProgram::findOrFail($id);if($item->image)Storage::disk('public')->delete($item->image);$item->delete();return response()->json(['message'=>'Program berhasil dihapus.']);}
}
