<?php
namespace App\Http\Controllers\Api;
use App\Models\Destination;
class DestinationController extends ResourceController {protected string $model=Destination::class;protected array $with=['category'];protected array $rules=['category_id'=>'nullable|exists:categories,id','name'=>'required|string|max:160','slug'=>'required|string|max:180|unique:destinations,slug','region'=>'required|string|max:100','location'=>'required|string|max:180','description'=>'nullable|string','image'=>'nullable|string|max:255'];}
