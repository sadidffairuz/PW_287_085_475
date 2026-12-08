<?php
namespace App\Http\Controllers\Api;
use App\Models\Category;
class CategoryController extends ResourceController {protected string $model=Category::class;protected array $rules=['name'=>'required|string|max:100','slug'=>'required|string|max:120|unique:categories,slug','description'=>'nullable|string'];}
