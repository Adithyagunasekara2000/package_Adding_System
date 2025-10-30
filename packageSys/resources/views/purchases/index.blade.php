<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Purchased Packages</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: #f5f7fa; 
            padding: 0; 
            color: #333; 
        }

        .header-nav {
            background-color: #ffffff;
            border-bottom: 1px solid #e0e4e8;
            padding: 15px 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .nav-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav-content h1 {
            color: #4A4E69;
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }
        .back-btn {
            text-decoration: none;
            background: #6C63FF;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: background .3s, transform 0.1s;
        }
        .back-btn:hover {
            background: #5b52e6;
            transform: translateY(-1px);
        }

        .main-content {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .page-title { 
            text-align: center; 
            color: #6C63FF; 
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 40px; 
        }

        .package-card { 
            background: #fff; 
            border-radius: 12px; 
            padding: 30px; 
            margin-bottom: 30px; 
            box-shadow: 0 6px 15px rgba(0,0,0,0.08); 
            border-left: 5px solid #6C63FF; 
            transition: 0.3s; 
        }
        .package-card.expired {
            border-left: 5px solid #FF6B6B; 
            opacity: 0.8;
        }
        .package-card:hover { 
            transform: translateY(-4px); 
            box-shadow: 0 8px 24px rgba(0,0,0,0.12); 
        }
        .package-title { 
            font-size: 24px; 
            font-weight: 700; 
            color: #333; 
            margin-bottom: 15px; 
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        
        .limit-section {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px;
        }
        .limit-item {
            background: #f8f8ff;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 14px;
            flex-grow: 1;
        }
        .limit-item strong {
            display: block;
            font-weight: 600;
            color: #4A4E69;
            margin-bottom: 3px;
        }
        .expired-text { color: #FF6B6B; font-weight: 600; }
        .active-text { color: #43AA8B; font-weight: 600; }

        .subcategory-list { 
            margin-top: 20px; 
            border-top: 1px solid #ddd; 
            padding-top: 20px; 
        }
        .subcategory-header {
            font-size: 18px;
            font-weight: 700;
            color: #6C63FF;
            margin-bottom: 15px;
        }
        .subcategory-item { 
            margin-bottom: 15px; 
            padding: 15px; 
            background: #ffffff; 
            border: 1px solid #f0f0f0;
            border-radius: 8px; 
            transition: 0.2s; 
        }
        .subcategory-item:hover { 
            background: #fcfcff; 
        }
        .subcategory-name { 
            font-weight: 600; 
            font-size: 16px; 
            color: #333;
        }
        .subcategory-limits { 
            font-size: 13px; 
            color: #555; 
            margin-top: 5px; 
        }
        .action-btn { 
            background: #43AA8B; 
            color: #fff; 
            border: none; 
            padding: 8px 14px; 
            border-radius: 6px; 
            cursor: pointer; 
            margin-top: 10px; 
            font-weight: 500;
            transition: background 0.3s;
        } 
        .action-btn:hover { 
            background: #388e73; 
        }

        .alert-message {
            text-align: center;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<div class="header-nav">
    <div class="nav-content">
        <h1>My Purchases</h1>
        <a href="{{ route('user.dashboard') }}" class="back-btn">← Back to Home</a>
    </div>
</div>

<div class="main-content">
    <h1 class="page-title">My Purchased Packages</h1>

    @if($purchases->isEmpty())
        <div class="alert-message">
            <p>You have not purchased any packages yet. <a href="{{ route('user.dashboard') }}" style="color: #6C63FF;">View available plans.</a></p>
        </div>
    @else
        @php
            $grouped = $purchases->groupBy('package_id');
        @endphp

        @foreach($grouped as $packageId => $packagePurchases)
            @php
                $packageLimit = $packagePurchases->first(fn($purchase) => $purchase->subcategory_id === null);
                $packageName = optional($packageLimit->package)->name ?? 'N/A';
                $packageExpires = $packageLimit?->expires_at; 
                $packageQuantity = $packageLimit?->quantity;
                $packageUsed = $packageLimit?->used_quantity ?? 0;
                $timeUnit = $packageLimit?->time_unit ?? 'days';
                $isPackageExpired = $packageExpires && $packageExpires->isPast();
                $cardClass = $isPackageExpired ? 'package-card expired' : 'package-card';

                // Latest extension request
                $extensionRequest = \App\Models\PackageExtensionRequest::where('user_id', auth()->id())
                    ->where('user_package_limitation_id', $packageLimit->id)
                    ->latest()
                    ->first();
            @endphp

            <div class="{{ $cardClass }}">
                <div class="package-title">{{ $packageName }}</div>

                <div class="limit-section">
                    <div class="limit-item">
                        <strong>Status</strong>
                        <span class="{{ $isPackageExpired ? 'expired-text' : 'active-text' }}">
                            {{ $isPackageExpired ? 'Expired' : 'Active' }}
                        </span>
                    </div>

                    <div class="limit-item">
                        <strong>Expires At</strong>
                        {{ $packageLimit->expires_at?->format('F j, Y H:i') ?? 'N/A' }}
                    </div>

                    @if($packageQuantity)
                        <div class="limit-item">
                            <strong>Quantity Usage</strong>
                            {{ $packageUsed }} / {{ $packageQuantity }}
                        </div>
                    @endif

                    {{-- Extension Button --}}
                    <div class="limit-item">
                        @if(!$extensionRequest)
                            <form action="{{ route('extensions.create', $packageLimit->package_id) }}" method="GET" style="display:inline;">
                                <button class="action-btn">Extend Package</button>
                            </form>
                        @elseif($extensionRequest->status === 'pending')
                            <button class="action-btn" style="background: #f5a623;" disabled>Pending Approval</button>
                        @elseif($extensionRequest->status === 'approved')
                            <button class="action-btn" style="background: #43AA8B;" disabled>Extended (Approved)</button>
                        @elseif($extensionRequest->status === 'rejected')
                            <button class="action-btn" style="background: #FF6B6B;" disabled>Rejected</button>
                        @endif
                    </div>
                </div>

                {{-- Subcategories --}}
                <div class="subcategory-list">
                    <div class="subcategory-header">Available Items</div>
                    @foreach($packagePurchases->whereNotNull('subcategory_id') as $purchase)
                        @php
                            $sub = $purchase->subcategory;
                            $subUsed = $purchase->used_quantity;
                            $subQuantity = $purchase->quantity;
                            $subExpiry = $purchase->expires_at;
                            $canView = (!$isPackageExpired && (!$subQuantity || $subUsed < $subQuantity)) &&
                                       (!$subExpiry || now()->lt($subExpiry));
                        @endphp

                        <div class="subcategory-item">
                            <div class="subcategory-name">{{ $sub?->name ?? 'N/A' }}</div>
                            <div class="subcategory-limits">
                                Expiry Date: {{ $subExpiry?->format('F j, Y H:i') ?? 'N/A' }}
                                <br>
                                Limit: {{ $subUsed }} / {{ $subQuantity ?? 'Unlimited' }}
                                @if($subQuantity && $subUsed >= $subQuantity) <span class="expired-text">(Limit Reached)</span> @endif
                            </div>

                            <div style="margin-top: 10px;">
                                @if($canView)
                                    @if($sub?->pdf_file)
                                        <button class="action-btn" onclick="trackUsage({{ $sub->id }}, '{{ asset('storage/' . $sub->pdf_file) }}')">View PDF</button>
                                    @endif
                                    @if($sub?->video_url)
                                        <button class="action-btn" onclick="trackUsage({{ $sub->id }}, '{{ $sub->video_url }}')">Watch Video</button>
                                    @endif
                                @else
                                    <button class="action-btn" disabled style="background-color: #ccc; cursor: not-allowed;">
                                        @if($isPackageExpired || ($subExpiry && now()->gt($subExpiry))) Package Expired
                                        @elseif($subQuantity && $subUsed >= $subQuantity) Limit Reached
                                        @endif
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    @endif
</div>

<script>
function displayError(message) {
    const errorDiv = document.createElement('div');
    errorDiv.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #FF6B6B; color: white; padding: 15px; border-radius: 8px; z-index: 1000;';
    errorDiv.textContent = 'Error: ' + message;
    document.body.appendChild(errorDiv);
    setTimeout(() => { document.body.removeChild(errorDiv); }, 5000);
}

function trackUsage(subId, url) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '{{ csrf_token() }}';
    fetch('/track-usage/' + subId, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
    })
    .then(res => res.ok ? res.json() : res.json().then(data => { throw new Error(data.error || 'Server error'); }))
    .then(data => {
        if(data.error) { displayError(data.error); }
        else {
            window.open(url, '_blank');
            setTimeout(() => { location.reload(); }, 500);
        }
    })
    .catch(error => { displayError('Could not track usage. ' + error.message); });
}
</script>

</body>
</html>
