<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            min-height: 100vh;
        }

        /* --- Sidebar Style --- */
        .sidebar {
            width: 250px;
            background-color: #4A4E69; /* Darker, primary admin color */
            color: white;
            padding: 20px 0;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            position: fixed;
            height: 100%;
            z-index: 100;
        }
        .sidebar-header {
            text-align: center;
            margin-bottom: 30px;
            font-size: 1.5em;
            font-weight: 700;
            color: #6C63FF; /* Accent color */
        }
        .nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .nav-list a {
            display: block;
            padding: 15px 20px;
            text-decoration: none;
            color: #f0f2f5;
            font-weight: 500;
            transition: background 0.3s;
            border-left: 5px solid transparent;
        }
        .nav-list a:hover {
            background-color: #5d6380;
        }
        .nav-list a.active {
            background-color: #6C63FF;
            border-left-color: #43AA8B; /* Highlight */
        }
        
        /* --- Main Content Area --- */
        .main-content {
            margin-left: 250px; /* Space for the fixed sidebar */
            flex-grow: 1;
            padding: 20px;
        }
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }
        h1 {
            color: #4A4E69;
            margin: 0;
            font-size: 2.2em;
            font-weight: 700;
        }
        .header-actions a {
            text-decoration: none;
            background-color: #6C63FF;
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s;
        }
        .header-actions a:hover {
            background-color: #5b52e6;
        }

        /* --- Success Message Style --- */
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 10px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        /* --- Custom Styles from your original file for content (Table, Actions, etc.) --- */
        .table-wrapper {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border-radius: 12px;
            overflow: hidden;
        }
        th, td {
            padding: 18px 20px;
            border-bottom: 1px solid #f0f0f0;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #6C63FF;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9em;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover td {
            background-color: #fafafa;
        }
        .actions a {
            margin-right: 15px;
            color: #6C63FF;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .actions a:hover {
            color: #5b52e6;
        }
        .actions form {
            display: inline-block;
        }
        button.delete {
            background: none;
            border: none;
            color: #D62828;
            font-weight: 500;
            cursor: pointer;
            transition: color 0.2s;
            padding: 0;
        }
        button.delete:hover {
            color: #b81f1f;
        }
        .limit-detail {
            margin-bottom: 5px;
            line-height: 1.4;
            font-size: 0.95em;
        }
        .limit-detail strong {
            font-weight: 600;
            color: #6C63FF;
        }
        ul.subcategories {
            margin: 8px 0 0 0;
            padding-left: 15px;
            list-style-type: disc;
            font-size: 0.9em;
            color: #666;
        }
        hr {
            border: 0;
            border-top: 1px solid #f0f0f0;
            margin: 10px 0;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                box-shadow: none;
            }
            .main-content {
                margin-left: 0;
            }
            body {
                display: block;
            }
            .sidebar-header {
                padding-top: 10px;
            }
            .nav-list {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                border-top: 1px solid #5d6380;
            }
            .nav-list a {
                border-left: none;
                border-bottom: 3px solid transparent;
                padding: 10px 15px;
            }
            .nav-list a.active {
                border-left-color: transparent;
                border-bottom-color: #43AA8B;
                background-color: #5d6380;
            }
            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .header-actions {
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-header">
        Admin Panel
    </div>
    <ul class="nav-list">
        <li><a href="{{ route('admin.index') }}" class="active">Packages</a></li>
        <li><a href="{{ route('admin.users.index') }}">User Management</a></li>
        <li><a href="{{ route('admin.extensions.index') }}">Request</a></li>

        <li>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Logout
            </a>
        </li>
    </ul>
</div>

<div class="main-content">
    @yield('content')
</div>


<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

</body>
</html>