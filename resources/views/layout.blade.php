<!DOCTYPE html>
<html>
<head>
    <title>TIWS HOTEL</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f5ede3, #e9e1d8, #dcd4cb);
            font-family: 'Poppins', sans-serif;
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(90deg, #8c6e54, #a78b72, #c2a990);
            padding: 12px 20px;
            border-bottom: none;
            box-shadow: 0 3px 12px rgba(0,0,0,0.15);
        }
        .navbar-brand {
            font-weight: 600;
            letter-spacing: 0.5px;
            color: #ffffff !important;
        }

        #toggleSidebar {
            border-radius: 8px;
            border: none;
            background-color: #e9dcc9;
            color: #5a4636;
            font-weight: 600;
        }
        #toggleSidebar:hover {
            background-color: #dacbb7;
        }

        /* SIDEBAR */
        .sidebar {
            width: 230px;
            height: 100vh;
            position: fixed;
            top: 56px;
            left: 0;
            background: linear-gradient(180deg, #f7f2ea, #efe8df, #e4dbd0);
            border-right: 2px solid #d1c7bb;
            padding-top: 20px;
            transition: 0.3s;
            box-shadow: 3px 0 15px rgba(0,0,0,0.08);
        }
        .sidebar a {
            text-decoration: none;
            font-size: 15px;
            padding: 13px 22px;
            color: #5e4a3a;
            display: flex;
            align-items: center;
            border-radius: 12px;
            margin: 6px 10px;
            transition: 0.3s;
            font-weight: 500;
        }

        /* Hover */
        .sidebar a:hover {
            background: #c9b8a7;
            color: white !important;
        }

        /* Active */
        .sidebar .active {
            background: #8c6e54;
            color: #fff !important;
            font-weight: 600;
        }

        /* Icons */
        .sidebar a span.emoji {
            margin-right: 12px;
            font-size: 20px;
        }

        .menu-text { transition: 0.2s; }

        /* SIDEBAR COLLAPSED */
        .sidebar-collapsed {
            width: 75px;
        }
        .sidebar-collapsed .menu-text {
            display: none;
        }
        .sidebar-collapsed a {
            justify-content: center;
        }
        .sidebar-collapsed .emoji {
            margin-right: 0 !important;
        }

        /* CONTENT */
        .content {
            margin-left: 230px;
            padding: 35px 40px;
            transition: 0.3s;
        }
        .content-collapsed {
            margin-left: 75px !important;
        }

        /* Card Style */
        .card-custom {
            border-radius: 18px;
            border: none;
            padding: 22px;
            background: #f7f2ea;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }
        .card-custom:hover {
            transform: translateY(-4px);
            transition: 0.3s;
            box-shadow: 0 12px 26px rgba(0,0,0,0.12);
        }
    </style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar fixed-top">
    <div class="container-fluid">
        <button id="toggleSidebar" class="btn btn-sm">☰</button>
        <a class="navbar-brand">TIWS Hotel Admin</a>
    </div>
</nav>

<!-- SIDEBAR -->
<div id="sidebar" class="sidebar">

    <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
        <span class="emoji">🏨</span>
        <span class="menu-text">Dashboard</span>
    </a>

    <a href="{{ route('kategori.index') }}" class="{{ request()->is('kategori*') ? 'active' : '' }}">
        <span class="emoji">🛏️</span>
        <span class="menu-text">Kategori</span>
    </a>

    <a href="{{ route('kamar.index') }}" class="{{ request()->is('kamar*') ? 'active' : '' }}">
        <span class="emoji">🚪</span>
        <span class="menu-text">Kamar</span>
    </a>

</div>

<!-- MAIN CONTENT -->
<div id="content" class="content">
    @yield('content')
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const toggle = document.getElementById("toggleSidebar");
    const sidebar = document.getElementById("sidebar");
    const content = document.getElementById("content");

    toggle.addEventListener("click", () => {
        sidebar.classList.toggle("sidebar-collapsed");
        content.classList.toggle("content-collapsed");
    });
</script>

</body>
</html>
