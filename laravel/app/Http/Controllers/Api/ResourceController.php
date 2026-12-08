<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

abstract class ResourceController extends Controller
{
 protected string $model;
 protected array $rules=[];
 protected array $with=[];
 public function index(){return response()->json(['data'=>($this->model)::with($this->with)->latest()->paginate(15)]);}
 public function show(string $id){$item=($this->model)::with($this->with)->findOrFail($id);return response()->json(['data'=>$item]);}
 public function store(Request $request){$data=$request->validate($this->rules);$item=($this->model)::create($data);return response()->json(['message'=>'Data berhasil ditambahkan.','data'=>$item->load($this->with)],201);}
 public function update(Request $request,string $id){$item=($this->model)::findOrFail($id);$rules=[];$table=(new $this->model)->getTable();foreach($this->rules as $key=>$rule){$rule=str_replace('required|','sometimes|',$rule);$rule=preg_replace('/unique:([^,|]+),([^,|]+)/','unique:'.$table.',$2,'.$id,$rule);$rules[$key]=$rule;}$data=$request->validate($rules);$item->update($data);return response()->json(['message'=>'Data berhasil diperbarui.','data'=>$item->fresh()->load($this->with)]);}
 public function destroy(string $id){$item=($this->model)::findOrFail($id);$item->delete();return response()->json(['message'=>'Data berhasil dihapus.']);}
}
