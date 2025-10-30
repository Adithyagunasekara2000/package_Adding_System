<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\UserPackageLimitation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class PurchaseController extends Controller
{
    public function store($packageId)
    {
        $user = Auth::user();

        $package = Package::with(['subcategories', 'packageLimitations'])->findOrFail($packageId);

        if ($package->user_id == $user->id) {
            return back()->with('error', 'You cannot purchase your own package.');
        }

        $limitSource = $package->packageLimitations->first() ?? $package;

        $limitType = $limitSource->limit_type ?? 'quantity';
        $quantity = $limitSource->quantity ?? null;
        $timePeriod = $limitSource->time_period ?? null;
        $timeUnit = $limitSource->time_unit ?? 'days';

        $expiresAt = null;
        if (in_array($limitType, ['time', 'both']) && $timePeriod) {
            switch($timeUnit) {
                case 'minutes':
                    $expiresAt = Carbon::now()->addMinutes($timePeriod);
                    break;
                case 'hours':
                    $expiresAt = Carbon::now()->addHours($timePeriod);
                    break;
                case 'days':
                default:
                    $expiresAt = Carbon::now()->addDays($timePeriod);
                    break;
            }
        }

        $mainPackage = UserPackageLimitation::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'subcategory_id' => null,
            'limit_type' => $limitType,
            'quantity' => $quantity,
            'time_period' => $timePeriod,
            'time_unit' => $timeUnit,
            'remaining_quantity' => $quantity,
            'used_quantity' => 0,
            'expires_at' => $expiresAt,
        ]);

        foreach ($package->subcategories as $sub) {
            $subQuantity = $sub->quantity ?? $quantity;
            $subTimePeriod = $sub->time_period ?? $timePeriod;
            $subTimeUnit = $sub->time_unit ?? $timeUnit;

            $subExpiresAt = $expiresAt;
            if ($subTimePeriod && in_array($limitType, ['time', 'both'])) {
                switch($subTimeUnit) {
                    case 'minutes':
                        $subExpiresAt = Carbon::now()->addMinutes($subTimePeriod);
                        break;
                    case 'hours':
                        $subExpiresAt = Carbon::now()->addHours($subTimePeriod);
                        break;
                    case 'days':
                    default:
                        $subExpiresAt = Carbon::now()->addDays($subTimePeriod);
                        break;
                }
            }

            UserPackageLimitation::create([
                'user_id' => $user->id,
                'package_id' => $package->id,
                'subcategory_id' => $sub->id,
                'limit_type' => 'quantity',
                'quantity' => $subQuantity,
                'remaining_quantity' => $subQuantity,
                'used_quantity' => 0,
                'time_period' => $subTimePeriod,
                'time_unit' => $subTimeUnit,
                'expires_at' => $subExpiresAt,
            ]);
        }

        return back()->with('success', 'Package purchased successfully!');
    }

    public function index()
    {
        $userId = Auth::id();

        $purchases = UserPackageLimitation::with(['subcategory', 'package'])
            ->where('user_id', $userId)
            ->get();

        return view('purchases.index', compact('purchases'));
    }
}