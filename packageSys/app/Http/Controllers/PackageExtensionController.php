<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserPackageLimitation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Models\PackageExtensionRequest;

class PackageExtensionController extends Controller
{
    public function create($packageId)
    {
        $user = Auth::user();
        $package = UserPackageLimitation::with('package')
            ->where('user_id', $user->id)
            ->where('package_id', $packageId)
            ->whereNull('subcategory_id')
            ->firstOrFail();

        return view('extensions.create', compact('package'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'package_id' => 'required|exists:user_package_limitations,package_id',
            'extend_type' => 'required|in:time,quantity,both',
            'quantity' => 'nullable|numeric|min:1',
            'time_period' => 'nullable|numeric|min:1',
            'time_unit' => 'nullable|in:minutes,hours,days',
        ]);

        $package = UserPackageLimitation::where('user_id', $user->id)
            ->where('package_id', $request->package_id)
            ->whereNull('subcategory_id')
            ->firstOrFail();

        $existing = PackageExtensionRequest::where('user_id', $user->id)
            ->where('user_package_limitation_id', $package->id)
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            return back()->with('info', 'You already have a pending request for this package.');
        }

        PackageExtensionRequest::create([
            'user_id' => $user->id,
            'user_package_limitation_id' => $package->id,
            'extend_type' => $request->extend_type,
            'additional_quantity' => $request->quantity,
            'additional_time' => $request->time_period,
            'time_unit' => $request->time_unit,
            'status' => 'pending',
        ]);

        return redirect()->route('purchases.index')->with('success', 'Extension request sent to admin.');
    }

    public function adminIndex()
    {
        $requests = PackageExtensionRequest::with(['user', 'userPackageLimitation.package'])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.extensions.index', compact('requests'));
    }

    public function approve($id)
    {
        $extension = PackageExtensionRequest::findOrFail($id);

        $userPackageLimit = UserPackageLimitation::where('id', $extension->user_package_limitation_id)->first();

        if (!$userPackageLimit) {
            return back()->with('error', 'User package limitation not found.');
        }

        if (in_array($extension->extend_type, ['quantity', 'both']) && $extension->additional_quantity) {
            $userPackageLimit->quantity += $extension->additional_quantity;
            $userPackageLimit->remaining_quantity += $extension->additional_quantity;
        }

        if (in_array($extension->extend_type, ['time', 'both']) && $extension->additional_time) {
            $currentExpiry = $userPackageLimit->expires_at ?? now();

            $interval = match ($extension->time_unit) {
                'minutes' => \Carbon\CarbonInterval::minutes($extension->additional_time),
                'hours'   => \Carbon\CarbonInterval::hours($extension->additional_time),
                'days'    => \Carbon\CarbonInterval::days($extension->additional_time),
                default   => \Carbon\CarbonInterval::days($extension->additional_time),
            };

            $userPackageLimit->expires_at = $currentExpiry->add($interval);
        }

        $userPackageLimit->save();

        $subLimits = UserPackageLimitation::where('user_id', $userPackageLimit->user_id)
            ->where('package_id', $userPackageLimit->package_id)
            ->whereNotNull('subcategory_id')
            ->get();

        foreach ($subLimits as $sub) {
            if (in_array($extension->extend_type, ['quantity', 'both']) && $extension->additional_quantity) {
                $sub->quantity += $extension->additional_quantity;
                $sub->remaining_quantity += $extension->additional_quantity;
            }

            if (in_array($extension->extend_type, ['time', 'both']) && $extension->additional_time) {
                $sub->expires_at = ($sub->expires_at ?? now())->add($interval);
            }

            $sub->save();
        }

        $extension->status = 'approved';
        $extension->save();

        return back()->with('success', 'Extension approved and applied successfully.');
    }

    public function reject($id)
    {
        $req = PackageExtensionRequest::findOrFail($id);
        $req->status = 'rejected';
        $req->save();

        return back()->with('error', 'Extension request rejected.');
    }
}
