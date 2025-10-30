<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UserPackageLimitation;
use Illuminate\Support\Facades\Auth;

class CheckPackageLimit
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        $subcategory = $request->route('subcategory'); // model binding
        $subcategoryId = $subcategory->id;

        $limit = UserPackageLimitation::where('user_id', $user->id)
            ->where('subcategory_id', $subcategoryId)
            ->where(function($q){
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->first();

        if (!$limit) {
            return redirect()->back()->with('error', 'You have not purchased this package or it expired.');
        }

        if (($limit->limit_type == 'quantity' || $limit->limit_type == 'both') &&
            $limit->used_count >= $limit->quantity) {
            return redirect()->back()->with('error', 'You have reached your usage limit.');
        }

        // increment usage count
        if ($limit->limit_type == 'quantity' || $limit->limit_type == 'both') {
            $limit->increment('used_count');
        }

        return $next($request);
    }
}
