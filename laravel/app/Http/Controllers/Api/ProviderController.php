<?php
namespace App\Http\Controllers\Api;
use App\Models\Provider;
class ProviderController extends ResourceController {protected string $model=Provider::class;protected array $rules=['name'=>'required|string|max:160','email'=>'nullable|email|max:190|unique:providers,email','phone'=>'nullable|string|max:30','address'=>'nullable|string|max:255','description'=>'nullable|string'];}
