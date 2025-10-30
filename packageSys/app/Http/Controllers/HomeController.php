<?php

namespace App\Http\Controllers;
use App\Models\Package;
use Illuminate\Http\Request;

class HomeController extends Controller
{
   public function index()
{
$packages = Package::with(['subcategories', 'packageLimitations'])->get();    return view('packages.home', compact('packages'));
}

}
