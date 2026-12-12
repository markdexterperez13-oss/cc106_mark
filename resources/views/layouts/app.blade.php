<!DOCTYPE html>
<html>
<head>
    <title>User CRUD</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: sans-serif; }
        body { display: flex; background: #f4f4f4; }
        /* TOPBAR */
        .topbar {
            position: fixed; top: 0; left: 220px; right: 0; height: 60px;
            background: white; display: flex; align-items: center;
            justify-content: space-between; padding: 0 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); z-index: 10;
        }
        /* SIDEBAR */
        .sidebar {
            width: 220px; height: 100vh; background: #1e293b; color: white;
            position: fixed; top: 0; left: 0; padding: 20px;
        }
        .sidebar h2 { margin-bottom: 30px; font-size: 20px; }
        .sidebar a {
            display: block; color: #cbd5e1; text-decoration: none;
            padding: 10px; border-radius: 6px; margin-bottom: 5px;
        }
        .sidebar a:hover, .sidebar a.active { background: #2563eb; color: white; }
        /* CONTENT */
        .content { margin-left: 220px; margin-top: 60px; padding: 25px; width: 100%; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f4f4f4; }
        .btn { display: inline-block; padding: 8px 12px; background: #2563eb; color: white; text-decoration: none; border-radius: 6px; }
        .btn-green { background: #16a34a; }
        .btn-red { background: #dc2626; }
        .btn-gray { background: #6b7280; }
        form.inline { display: inline; }
        .alert { background: #dcfce7; padding: 10px; border-radius: 4px; margin: 10px 0; }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="/dashboard" class="{{ request()->is('dashboard*') ? 'active' : '' }}">📊 Dashboard</a>
    <a href="/users" class="{{ request()->is('users*') ? 'active' : '' }}">👥 Users</a>
    <a href="/posts" class="{{ request()->is('posts*') ? 'active' : '' }}">📝 Posts</a>
    <a href="/settings" class="{{ request()->is('settings*') ? 'active' : '' }}">⚙️ Settings</a>
</div>

    <!-- TOPBAR -->
    <div class="topbar">
        <h3>User CRUD</h3>
        <span>Hi, Admin 👋 | <a href="#">Logout</a></span>
    </div>

    <!-- CONTENT -->
    <div class="content">
        @yield('content')
    </div>

</body>
</html>