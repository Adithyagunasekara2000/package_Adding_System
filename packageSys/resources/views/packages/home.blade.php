<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Packages</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fa;
            padding: 0;
            margin: 0;
            color: #333;
            min-height: 100vh;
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
        .nav-buttons a, .nav-buttons button {
            text-decoration: none;
            background: #6C63FF;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            margin-left: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: background .3s, transform 0.1s;
        }
        .nav-buttons button.secondary {
            background: #FF6B6B;
        }
        .nav-buttons a:hover, .nav-buttons button:hover {
            background: #5b52e6;
            transform: translateY(-1px);
        }
        .nav-buttons button.secondary:hover {
            background: #e65c5c;
        }

        .main-content {
            max-width: 1200px;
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

        .packages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .package-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            border-top: 5px solid #6C63FF;
            display: flex;
            flex-direction: column;
            transition: transform .3s;
        }

        .package-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.12);
        }

        .package-title {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .package-price {
            font-size: 36px;
            color: #4A4E69;
            font-weight: 800;
            margin-bottom: 20px;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 15px;
        }

        .package-description {
            font-size: 15px;
            color: #555;
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .section-header {
            font-size: 16px;
            font-weight: 600;
            color: #6C63FF;
            margin: 15px 0 10px;
        }

        .limit-info-item {
            font-size: 14px;
            color: #444;
            margin-bottom: 5px;
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px dashed #f0f0f0;
        }
        .limit-info-item:last-child {
            border-bottom: none;
        }

        .limit-info-item strong {
            color: #333;
        }
        
        .subcategories-list {
            list-style: none;
            padding: 0;
            margin: 10px 0 0;
        }
        
        .subcategories-list li {
            background: #f8f8ff;
            padding: 8px 10px;
            border-radius: 6px;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .buy-btn {
            background: #43AA8B;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
            transition: background .3s;
        }

        .buy-btn:hover {
            background: #388e73;
        }

        @media (max-width: 768px) {
            .nav-content {
                flex-direction: column;
                gap: 15px;
            }
            .page-title {
                font-size: 28px;
            }
            .packages-grid {
                grid-template-columns: 1fr;
            }
        }

        .custom-modal-backdrop {
            display: none;
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
            align-items: center;
            justify-content: center;
        }

        .custom-modal-content {
            background-color: #fefefe;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            text-align: center;
        }

        .custom-modal-content h2 {
            color: #6C63FF;
            margin-top: 0;
            font-size: 22px;
            font-weight: 700;
        }

        .custom-modal-content p {
            font-size: 16px;
            margin-bottom: 30px;
        }

        .modal-buttons button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin: 0 10px;
            transition: background 0.2s;
        }

        .modal-buttons .cancel-btn {
            background-color: #f0f0f0;
            color: #333;
        }

        .modal-buttons .cancel-btn:hover {
            background-color: #e0e0e0;
        }

        .modal-buttons .confirm-btn {
            background-color: #43AA8B;
            color: white;
        }

        .modal-buttons .confirm-btn:hover {
            background-color: #388e73;
        }
    </style>
    <script>
        function confirmPurchase(packageName) {
            console.log(`Purchase initiated for ${packageName}. Confirmation step skipped due to environment constraints. In a real app, a confirmation modal would appear here.`);
            return true; 
        }

        function handlePurchaseClick(event, packageName) {
            event.preventDefault();
            
            document.getElementById('modal-package-name').textContent = packageName;
            document.getElementById('modal-confirm-btn').onclick = function() {
                document.getElementById('custom-confirm-modal').style.display = 'none';
                const form = event.target.closest('form');
                if (form) {
                    form.submit();
                }
            };
            document.getElementById('custom-confirm-modal').style.display = 'flex';
        }
        
        function closeCustomModal() {
            document.getElementById('custom-confirm-modal').style.display = 'none';
        }
    </script>
</head>
<body>

<div id="custom-confirm-modal" class="custom-modal-backdrop">
    <div class="custom-modal-content">
        <h2>Confirm Purchase</h2>
        <p>Are you sure you want to purchase the package: <strong id="modal-package-name"></strong>?</p>
        <div class="modal-buttons">
            <button class="cancel-btn" onclick="closeCustomModal()">Cancel</button>
            <button class="confirm-btn" id="modal-confirm-btn">Yes, Buy Now</button>
        </div>
    </div>
</div>

<div class="header-nav">
    <div class="nav-content">
        <h1>Choose Your Plan</h1>
        <div class="nav-buttons">
       <div class="nav-buttons">
    

    
    <a href="{{ route('purchases.index') }}">My Purchases</a>
    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="secondary">Logout</button>
    </form>
</div>

    </div>
</div>

<div class="main-content">
    <h1 class="page-title">Available Packages</h1>

    <div class="packages-grid">
        @foreach($packages as $package)
            <div class="package-card">
                <h2 class="package-title">{{ $package->name }}</h2>
                <p class="package-price">${{ number_format($package->price, 2) }}</p>

                <p class="package-description">{{ $package->description }}</p>

                <div class="section-header">Package Limitations</div>
                <div style="padding: 10px 0; border: 1px solid #f0f0f0; border-radius: 6px; padding: 15px;">
                    <div class="limit-info-item">
                        <span>Type:</span> <strong>{{ ucfirst($package->limit_type ?? 'N/A') }}</strong>
                    </div>
                    @if($package->quantity)
                        <div class="limit-info-item">
                            <span>Quantity Limit:</span> <strong>{{ $package->quantity }}</strong>
                        </div>
                    @endif
                   @if($package->time_period)
                        <div class="limit-info-item">
                            <span>Time Period:</span> 
                            <strong>{{ $package->time_period }} {{ $package->time_unit ?? 'days' }}</strong>
                        </div>
                    @endif

                </div>

                @if($package->subcategories->count() > 0)
                    <div class="section-header">Includes Subcategories</div>
                    <ul class="subcategories-list">
                        @foreach($package->subcategories as $sub)
                            <li>
                                <strong>{{ $sub->name }}</strong> - ${{ number_format($sub->price, 2) }}
                                <br>
                               @if($sub->quantity || $sub->time_period)
                                <small style="color: #666;">
                                    @if($sub->quantity) Qty: {{ $sub->quantity }} @endif
                                    @if($sub->quantity && $sub->time_period) | @endif
                                    @if($sub->time_period) Time: {{ $sub->time_period }} {{ $sub->time_unit ?? 'days' }} @endif
                                </small>
                            @endif

                            </li>
                        @endforeach
                    </ul>
                @endif

                <form action="{{ route('purchase.store', $package->id) }}" method="POST">
                    @csrf
                    <button 
                        type="button" 
                        class="buy-btn" 
                        onclick="handlePurchaseClick(event, '{{ $package->name }}')"
                    >
                        Buy Now
                    </button>
                </form>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>
