<?php
namespace App\Http\Controllers;
use App\Models\AdventureProgram;
use Illuminate\View\View;
class ProgramPageController extends Controller
{
 public function index(): View { $programs=AdventureProgram::with(['category','destination'])->latest()->get(); return view('programs.index',compact('programs')); }
}
