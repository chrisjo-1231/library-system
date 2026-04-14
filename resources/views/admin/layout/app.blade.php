<!DOCTYPE html>
<html>

<head>
    <title>LPIHS Library Management System</title>

    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f6f9;
        }

        /* SIDEBAR */
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #355f8a;
            position: fixed;
            top: 0;
            left: 0;
            color: white;
            text-align: center;
        }

        .sidebar .logo {
            padding: 15px 10px 5px 10px;
        }

        .sidebar .logo img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: white;
            padding: 5px;
        }

        .sidebar h3 {
            padding: 5px 10px 15px 10px;
            margin: 0;
            font-size: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .sidebar a {
            display: block;
            padding: 12px 15px;
            color: white;
            text-decoration: none;
            text-align: left;
        }

        .sidebar a:hover {
            background: #24496b;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 220px;
            padding: 20px 30px;
        }

        .koha-header {
            background: #355f8a;
            color: white;
            padding: 12px 20px;
            margin: -20px -30px 20px -30px;
            /* extend hanggang gilid */
            border-radius: 0;
        }

        /* BUTTON */
        .koha-btn {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        /* TABLE */
        .koha-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .koha-table th {
            background: #355f8a;
            color: white;
            padding: 10px;
        }

        .koha-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
    </style>

</head>

<body>

    <div class="sidebar">

        <!-- LOGO -->
        <div class="logo">
            <img src="{{ asset('images/luis-lapad.jpg') }}" alt="School Logo">
        </div>

        <h3>LPIHS Library Admin</h3>

        <a href="{{ route('admin.books.index') }}">📚 Books</a>

    </div>

    <div class="main">
        @yield('content')
    </div>

</body>

</html>