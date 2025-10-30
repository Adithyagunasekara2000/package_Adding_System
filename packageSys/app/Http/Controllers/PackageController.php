<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\PackageLimitation;
use App\Models\Subcategory;
use Illuminate\Support\Facades\Auth;

class PackageController extends Controller
{
    public function index()
    {
      
        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin(); 

        if ($isAdmin) {
           
            $packages = Package::with(['subcategories'])->get();

           
            return view('admin.index', compact('packages'));
        } else {
           
            $packages = Package::with(['subcategories'])->get();

          
            return view('packages.home', compact('packages'));
        }
    }

 
    public function create()
    {
        return view('packages.create');
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric',
        'description' => 'nullable|string',
        'limit_type' => 'required|in:quantity,time,both',
        'quantity' => 'nullable|integer',
        'time_period' => 'nullable|integer',
        'subcategories' => 'nullable|array',
        'subcategories.*.name' => 'required|string',
        'subcategories.*.price' => 'required|numeric',
        'subcategories.*.pdf_file' => 'nullable|file|mimes:pdf|max:10240',
        'subcategories.*.video_url' => 'nullable|url',
    ]);

   
   $package = Package::create([
    'user_id' => auth()->id(),
    'name' => $request->name,
    'price' => $request->price,
    'description' => $request->description,
    'limit_type' => $request->limit_type,
    'quantity' => $request->quantity,
    'time_period' => $request->time_period,
    'time_unit' => $request->time_unit ?? 'days',
]);


if ($request->has('subcategories')) {
    foreach ($request->subcategories as $index => $sub) {
        $pdfPath = null;

        if ($request->hasFile("subcategories.$index.pdf_file")) {
            $pdfPath = $request->file("subcategories.$index.pdf_file")->store('subcategories_pdfs', 'public');
        }

   Subcategory::create([
    'package_id'  => $package->id,
    'name'        => $sub['name'],
    'price'       => $sub['price'],
    'limit_type'  => $sub['limit_type'] ?? $request->limit_type,
    'quantity'    => $sub['quantity'] ?? $request->quantity,
    'time_period' => $sub['time_period'] ?? $request->time_period,
    'time_unit'   => $sub['time_unit'] ?? $request->time_unit ?? 'days',
    'pdf_file'    => $pdfPath,
    'video_url'   => $sub['video_url'] ?? null,
]);


    }
}


    return redirect()->route('packages.store')
        ->with('success', 'Package created successfully!');
}


public function edit(Package $package)
{
    if ($package->user_id !== Auth::id()) {
        abort(403, 'Unauthorized action. You do not own this package.');
    }
    
    $package->load('subcategories'); 

    return view('packages.edit', compact('package'));
}


public function update(Request $request, Package $package)
{
    if ($package->user_id !== Auth::id()&& !Auth::user()->is_admin) {
        abort(403, 'Unauthorized action. You do not own this package.');
    }
    
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric',
        'description' => 'nullable|string',
        'limit_type' => 'required|in:quantity,time,both',
        'quantity' => 'nullable|integer',
        'time_period' => 'nullable|integer',
        'subcategories' => 'nullable|array',
        'subcategories.*.name' => 'required|string',
        'subcategories.*.price' => 'required|numeric',
        'subcategories.*.limit_type' => 'nullable|in:quantity,time,both',
        'subcategories.*.quantity' => 'nullable|integer',
        'subcategories.*.time_period' => 'nullable|integer',
        'subcategories.*.pdf_file' => 'nullable|file|mimes:pdf|max:10240',
        'subcategories.*.video_url' => 'nullable|url',
    ]);
    
    $package->update([
        'name' => $request->name,
        'price' => $request->price,
        'description' => $request->description,
        'limit_type' => $request->limit_type,
        'quantity' => $request->quantity,
        'time_period' => $request->time_period,
        'time_unit' => $request->time_unit,
    ]);

    if ($request->has('subcategories')) {
        foreach ($request->subcategories as $subId => $subData) {
            $subcategory = Subcategory::find($subId);

            if ($subcategory && $subcategory->package_id === $package->id) {
                $updateData = [
                   'name' => $subData['name'],
            'price' => $subData['price'],
            'limit_type' => $subData['limit_type'] ?? null,
            'quantity' => $subData['quantity'] ?? null,
            'time_period' => $subData['time_period'] ?? null,
            'time_unit' => $subData['time_unit'] ?? 'days',
            'video_url' => $subData['video_url'] ?? null,
                ];

                if ($request->hasFile("subcategories.$subId.pdf_file")) {
                    $updateData['pdf_file'] = $request->file("subcategories.$subId.pdf_file")->store('subcategories_pdfs', 'public');
                }
                
                if (array_key_exists('video_url', $subData)) {
                    $updateData['video_url'] = $subData['video_url'];
                }

                $subcategory->update($updateData);
            }
        }
    }
    
    return redirect()->route('admin.index')->with('success', 'Package updated successfully!');
}


public function destroy($id)
{
    $package = Package::findOrFail($id);
    
    if ($package->user_id !== Auth::id()) {
        abort(403, 'Unauthorized action. You do not own this package.');
    }

    $package->subcategories()->delete();
    $package->limitations()->delete();

    $package->delete();

    return redirect()->route('admin.index')->with('success', 'Package deleted successfully!');
}

public function myPurchases()
{
    $user = auth()->user();

    $purchases = \App\Models\UserPackageLimitation::with(['subcategory.package', 'packageLimitation'])
        ->where('user_id', $user->id)
        ->get();

    return view('purchases.index', compact('purchases'));
}
}
