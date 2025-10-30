<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Package</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family:'Poppins',sans-serif;
            background:#f9f9ff;
            padding:40px;
            color:#333;
        }
        .container {
            background:white;
            max-width:700px; /* Increased max width for better layout */
            margin:0 auto;
            padding:30px 40px;
            border-radius:12px; /* Slightly more rounded */
            box-shadow:0 8px 25px rgba(0,0,0,0.1); /* Stronger, softer shadow */
        }
        h2 {
            text-align:center;
            color:#6C63FF;
            margin-bottom: 25px;
            font-weight: 600;
        }
        label {
            display:block;
            margin-top:18px;
            margin-bottom: 5px;
            font-weight:600; /* Bolder labels */
            color: #4a4a4a;
        }
        input, select, textarea {
            width:100%;
            padding:12px;
            border-radius:8px;
            border:1px solid #ddd;
            transition: border-color 0.3s, box-shadow 0.3s;
            box-sizing: border-box; /* Include padding and border in the element's total width and height */
        }
        input:focus, select:focus, textarea:focus {
            border-color: #6C63FF;
            box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.2);
            outline: none;
        }

        /* Styling for the main button */
        button {
            background-color:#6C63FF;
            color:white;
            border:none;
            padding:12px 20px;
            border-radius:8px;
            margin-top:30px;
            cursor:pointer;
            width:100%;
            font-size:17px;
            font-weight: 600;
            transition: background-color 0.3s, transform 0.1s;
        }
        button:hover {
            background-color:#5b52e6;
            transform: translateY(-1px);
        }
        
        /* Styling for subcategory sections */
        .subcategory-block {
            border:1px solid #e0e0e0;
            padding:15px;
            margin-bottom:15px;
            border-radius:8px;
            background: #fcfcfc;
        }
        .subcategory-block label {
            font-weight: 500;
            margin-top: 10px;
        }
        .back {
            display:inline-block;
            margin-top:20px;
            color:#6C63FF;
            text-decoration:none;
            font-weight: 500;
            transition: color 0.3s;
        }
        .back:hover {
            color: #5b52e6;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Package</h2>
    <form action="{{ route('packages.update', $package->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Package Name</label>
        <input type="text" name="name" value="{{ old('name', $package->name) }}" required>

        <label>Price</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $package->price) }}" required>

        <label>Description</label>
        <textarea name="description" rows="3">{{ old('description', $package->description) }}</textarea>

<label>Limit Type</label>
<select name="limit_type" id="limit_type" onchange="toggleFields()">
    <option value="quantity" {{ old('limit_type', $package->limit_type)=='quantity'?'selected':'' }}>Quantity</option>
    <option value="time" {{ old('limit_type', $package->limit_type)=='time'?'selected':'' }}>Time Period</option>
    <option value="both" {{ old('limit_type', $package->limit_type)=='both'?'selected':'' }}>Both</option>
</select>

<div id="quantity_field">
    <label>Quantity</label>
    <input type="number" name="quantity" value="{{ old('quantity', $package->quantity) }}">
</div>

<div id="time_field">
    <label>Time Period</label>
    <div style="display: flex; gap: 10px;">
        <input type="number" name="time_period" 
               value="{{ old('time_period', $package->time_period) }}" style="flex:1;">
        <select name="time_unit" style="flex:1;">
            <option value="days" {{ old('time_unit', $package->time_unit)=='days'?'selected':'' }}>Days</option>
            <option value="hours" {{ old('time_unit', $package->time_unit)=='hours'?'selected':'' }}>Hours</option>
            <option value="minutes" {{ old('time_unit', $package->time_unit)=='minutes'?'selected':'' }}>Minutes</option>
        </select>
    </div>
</div>


<h3>Subcategories</h3>
@if($package->subcategories->count() > 0)
    {{-- Loop through existing subcategories to edit --}}
    @foreach($package->subcategories as $sub)
        <div class="subcategory-block">
            <label>Subcategory Name (ID: {{ $sub->id }})</label>
            <input type="text" name="subcategories[{{ $sub->id }}][name]" value="{{ old('subcategories.'.$sub->id.'.name', $sub->name) }}" required>
            
            <label>Price</label>
            <input type="number" step="0.01" name="subcategories[{{ $sub->id }}][price]" value="{{ old('subcategories.'.$sub->id.'.price', $sub->price) }}" required>

            {{-- Subcategory Limits (Use sub's direct fields for current values) --}}
            <label>Sub Limit Type</label>
            <select name="subcategories[{{ $sub->id }}][limit_type]">
                <option value="quantity" {{ old('subcategories.'.$sub->id.'.limit_type', $sub->limit_type)=='quantity'?'selected':'' }}>Quantity</option>
                <option value="time" {{ old('subcategories.'.$sub->id.'.limit_type', $sub->limit_type)=='time'?'selected':'' }}>Time</option>
                <option value="both" {{ old('subcategories.'.$sub->id.'.limit_type', $sub->limit_type)=='both'?'selected':'' }}>Both</option>
            </select>

            <label>Sub Quantity</label>
            <input type="number" name="subcategories[{{ $sub->id }}][quantity]" value="{{ old('subcategories.'.$sub->id.'.quantity', $sub->quantity) }}">

           <label>Sub Time Period</label>
<div style="display: flex; gap: 10px;">
    <input type="number" name="subcategories[{{ $sub->id }}][time_period]" 
           value="{{ old('subcategories.'.$sub->id.'.time_period', $sub->time_period) }}" style="flex:1;">
    <select name="subcategories[{{ $sub->id }}][time_unit]" style="flex:1;">
        <option value="days" {{ old('subcategories.'.$sub->id.'.time_unit', $sub->time_unit)=='days'?'selected':'' }}>Days</option>
        <option value="hours" {{ old('subcategories.'.$sub->id.'.time_unit', $sub->time_unit)=='hours'?'selected':'' }}>Hours</option>
        <option value="minutes" {{ old('subcategories.'.$sub->id.'.time_unit', $sub->time_unit)=='minutes'?'selected':'' }}>Minutes</option>
    </select>
</div>

            {{-- ADDED PDF FILE INPUT --}}
            <label style="margin-top: 15px;">PDF File (Current: **{{ $sub->pdf_file ? 'Uploaded' : 'None' }}**)</label>
            <input type="file" name="subcategories[{{ $sub->id }}][pdf_file]" accept="application/pdf">
            
            {{-- ADDED VIDEO URL INPUT (using 'video_url' which aligns with your create method) --}}
            <label>Video URL</label>
            <input type="url" name="subcategories[{{ $sub->id }}][video_url]" value="{{ old('subcategories.'.$sub->id.'.video_url', $sub->video_url) }}">

        </div>
    @endforeach
@else
    <p>No subcategories added yet.</p>
@endif


        <button type="submit">Update Package</button>
    </form>
    <a href="{{ route('packages.store') }}" class="back">← Back to List</a>
</div>

<script>
function toggleFields() {
    const type = document.getElementById('limit_type').value;
    document.getElementById('quantity_field').style.display = (type === 'quantity' || type === 'both') ? 'block' : 'none';
    document.getElementById('time_field').style.display = (type === 'time' || type === 'both') ? 'block' : 'none';
}
toggleFields();
</script>

</body>
</html>
