<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subcategory;
use App\Models\UserPackageLimitation;

class UsageController extends Controller
{
  

    public function trackUsage(Subcategory $subcategory)
{
$user = auth()->user();

$subLimit = UserPackageLimitation::where('user_id', $user->id)
    ->where('subcategory_id', $subcategory->id)
    ->first();

if (!$subLimit) {
    return response()->json(['error' => 'You have not purchased this subcategory.'], 403);
}

$packageLimit = UserPackageLimitation::where('user_id', $user->id)
    ->where('package_id', $subcategory->package_id)
    ->whereNull('subcategory_id')
    ->first();

if ($subLimit->expires_at && now()->gt($subLimit->expires_at)) {
    return response()->json(['error' => 'This subcategory has expired.'], 403);
}

if ($packageLimit && $packageLimit->expires_at && now()->gt($packageLimit->expires_at)) {
    return response()->json(['error' => 'The overall package has expired.'], 403);
}

if ($subLimit->remaining_quantity <= 0) {
    return response()->json(['error' => 'You reached this subcategory limit.'], 403);
}

$subLimit->increment('used_quantity');
$subLimit->decrement('remaining_quantity');

if ($packageLimit) {
    $packageLimit->increment('used_quantity');
    $packageLimit->decrement('remaining_quantity');
}

return response()->json(['success' => true]);




}

}
