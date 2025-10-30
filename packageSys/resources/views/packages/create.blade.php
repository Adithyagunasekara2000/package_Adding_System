<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Package</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f9f9ff; padding: 40px; color: #333; }
        .container { background: white; max-width: 900px; margin: 0 auto; padding: 25px 30px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.05); }
        h2 { text-align: center; color: #6C63FF; }
        label { display: block; margin-top: 15px; font-weight: 500; }
        input, select, textarea { width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ccc; margin-top: 5px; }
        button { background-color: #6C63FF; color: white; border: none; padding: 10px 18px; border-radius: 6px; margin-top: 20px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #5b52e6; }
        .subcategory-box { border: 1px solid #ddd; border-radius: 8px; padding: 15px; margin-top: 15px; background: #f1f0ff; position: relative; }
        .remove-btn { background: crimson; color: white; border: none; padding: 6px 10px; border-radius: 5px; cursor: pointer; position: absolute; right: 10px; top: 10px; }
        .back { display: inline-block; margin-top: 15px; color: #6C63FF; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Create Package</h2>
    <form action="{{ route('packages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Main Package --}}
        <label>Package Name</label>
        <input type="text" name="name" required>

        <label>Price</label>
        <input type="number" step="0.01" name="price" required>

        <label>Description</label>
        <textarea name="description" rows="3"></textarea>

        <label>Default Limit Type</label>
        <select name="limit_type" id="limit_type" required onchange="toggleMainFields()">
            <option value="quantity">Quantity</option>
            <option value="time">Time Period</option>
            <option value="both">Both</option>
        </select>

        <div id="quantity_field">
            <label>Default Quantity Limit</label>
            <input type="number" name="quantity" placeholder="Enter quantity limit">
        </div>

        <div id="time_field">
           <label>Default Time Period</label>
<div style="display:flex;gap:10px;align-items:center;">
    <input type="number" name="time_period" placeholder="Enter time period" style="flex:1;">
    <select name="time_unit" style="flex:1;">
        <option value="minutes">Minutes</option>
        <option value="hours">Hours</option>
        <option value="days" selected>Days</option>
    </select>
</div>


        {{-- Subcategories --}}
        <h3 style="margin-top:30px;color:#6C63FF;">Subcategories</h3>
        <div id="subcategory_container"></div>
        <button type="button" class="add-btn" onclick="addSubcategory()">+ Add Subcategory</button>

        <button type="submit">Save Package</button>
    </form>
    <a href="{{ route('packages.store') }}" class="back">← Back to List</a>
</div>
<script>
let subIndex = 0;

function addSubcategory() {
    const container = document.getElementById('subcategory_container');
    const box = document.createElement('div');
    box.classList.add('subcategory-box');
    box.innerHTML = `
        <button type="button" class="remove-btn" onclick="removeSubcategory(this)">Remove</button>
        
        <label>Subcategory Name</label>
        <input type="text" name="subcategories[${subIndex}][name]" required>

        <label>Price</label>
        <input type="number" step="0.01" name="subcategories[${subIndex}][price]" required>

        <label>Limit Type:</label>
<select name="subcategories[${subIndex}][limit_type]">
    <option value="quantity">Quantity</option>
    <option value="time">Time</option>
    <option value="both">Both</option>
</select>

<label>Quantity:</label>
<input type="number" name="subcategories[${subIndex}][quantity]" min="1">

<label>Time Period:</label>
<div style="display:flex;gap:10px;align-items:center;">
    <input type="number" name="subcategories[${subIndex}][time_period]" min="1" style="flex:1;">
    <select name="subcategories[${subIndex}][time_unit]" style="flex:1;">
        <option value="minutes">Minutes</option>
        <option value="hours">Hours</option>
        <option value="days" selected>Days</option>
    </select>
</div>




        <label>Upload PDF (optional)</label>
        <input type="file" name="subcategories[${subIndex}][pdf_file]" accept="application/pdf">

        <label>Video URL (optional)</label>
        <input type="url" name="subcategories[${subIndex}][video_url]" placeholder="https://youtube.com/...">
    `;
    container.appendChild(box);
    subIndex++;
}

function removeSubcategory(btn) {
    btn.parentElement.remove();
}
</script>

</body>
</html>
