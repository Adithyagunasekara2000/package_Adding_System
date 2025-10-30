<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Package Extension</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f5f7fa; padding: 0; color: #333; }
        .container { max-width: 600px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 6px 15px rgba(0,0,0,0.08); }
        h1 { text-align: center; color: #6C63FF; margin-bottom: 30px; }
        label { display: block; margin: 15px 0 5px; font-weight: 600; }
        input, select { width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ddd; }
        button { margin-top: 20px; background: #43AA8B; color: white; padding: 10px 15px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; transition: 0.3s; }
        button:hover { background: #388e73; }
        .back-btn { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #6C63FF; font-weight: 600; }
    </style>
</head>
<body>

<div class="container">
    <a href="{{ route('purchases.index') }}" class="back-btn">← Back to My Packages</a>
    <h1>Request Package Extension</h1>

    <form action="{{ route('extensions.store') }}" method="POST">
        @csrf
        <input type="hidden" name="package_id" value="{{ $package->package_id }}">

        <label for="extend_type">Extension Type</label>
        <select name="extend_type" id="extend_type" required>
            <option value="time">Time</option>
            <option value="quantity">Quantity</option>
            <option value="both">Both</option>
        </select>

        <label for="quantity">Additional Quantity (if applicable)</label>
        <input type="number" name="quantity" id="quantity" min="1" placeholder="Enter quantity">

        <label for="time_period">Additional Time Period (if applicable)</label>
        <input type="number" name="time_period" id="time_period" min="1" placeholder="Enter time">

        <label for="time_unit">Time Unit</label>
        <select name="time_unit" id="time_unit">
            <option value="minutes">Minutes</option>
            <option value="hours">Hours</option>
            <option value="days" selected>Days</option>
        </select>

        <button type="submit">Send Extension Request</button>
    </form>
</div>

</body>
</html>
