<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\UserPackageLimitation;

class UserController extends Controller
{
   public function index()
{
    if (!Auth::user() || Auth::user()->role !== 'admin') {
        abort(403, 'Unauthorized access.');
    }

    $users = User::all();
    $purchases = UserPackageLimitation::with(['user', 'package', 'subcategory'])
        ->orderByDesc('created_at')
        ->get();

    return view('admin.users.index', compact('users', 'purchases'));
}

}
