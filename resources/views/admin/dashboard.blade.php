<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | FreshTrack</title>

    <style>
        :root {
            --bg-color: #eef5dc;
            --card-bg: #ffffff;
            --text-color: #222;
            --muted-text: #777;
            --sidebar-bg: #5f7f6b;
            --accent: #5f7f6b;
            --border-color: #e0e0e0;
        }

        body.dark-mode {
            --bg-color: #121212;
            --card-bg: #1e1e1e;
            --text-color: #f1f1f1;
            --muted-text: #aaa;
            --sidebar-bg: #1b3a2f;
            --accent: #7fbf9b;
            --border-color: #2a2a2a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            background: var(--bg-color);
            color: var(--text-color);
        }

        /* ===== Sidebar ===== */
        .sidebar {
            width: 240px;
            background: var(--sidebar-bg);
            color: white;
            padding: 24px 16px;
            position: fixed;
            top: 0;
            left: -260px;
            height: 100vh;
            transition: 0.3s ease;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .sidebar.show { left: 0; }

        .logo {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .menu a {
            text-decoration: none;
            color: #f1f1f1;
            padding: 12px 16px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.2s;
        }

        .menu a:hover { background: rgba(255,255,255,0.15); }

        .menu a.active {
            background: var(--card-bg);
            color: var(--accent);
        }

        .menu .logout {
            margin-top: auto;
            background: rgba(0,0,0,0.15);
        }

        /* ===== Main ===== */
        .main { padding: 32px; }

        .topbar {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
        }

        /* ===== HAMBURGER BUTTON ===== */
        .hamburger-btn {
            width: 42px;
            height: 42px;
            background: var(--card-bg);
            border: none;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .hamburger-btn span {
            width: 20px;
            height: 2px;
            background: var(--text-color);
            border-radius: 2px;
            transition: 0.3s ease;
        }

        body.dark-mode .hamburger-btn {
            background: #000;
        }

        body.dark-mode .hamburger-btn span {
            background: #fff;
        }

        /* Animation when open */
        .hamburger-btn.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .hamburger-btn.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger-btn.active span:nth-child(3) {
            transform: rotate(-45deg) translate(5px, -5px);
        }

        /* ===== Header ===== */
        .page-header {
            background: var(--accent);
            color: white;
            padding: 22px 28px;
            border-radius: 16px;
            margin-bottom: 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dark-toggle {
            background: var(--card-bg);
            border: none;
            padding: 8px 12px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
        }

        body.dark-mode .dark-toggle {
            background: #000;
            color: #fff;
        }

        /* ===== Stats ===== */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--card-bg);
            padding: 24px;
            border-radius: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-card h4 {
            color: var(--muted-text);
            font-size: 14px;
        }

        .stat-card h1 { font-size: 28px; }

        /* ===== Card ===== */
        .card {
            background: var(--card-bg);
            padding: 24px;
            border-radius: 16px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th {
            text-align: left;
            color: var(--muted-text);
            padding-bottom: 10px;
        }

        td {
            padding: 14px 0;
            border-top: 1px solid var(--border-color);
        }

        .status-active { color: #4caf50; }
        .status-blocked { color: #f44336; }

        .btn {
            padding: 8px 14px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            background: #34495e;
            color: white;
        }

        .search-input {
            padding: 8px 14px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--card-bg);
            color: var(--text-color);
        }

        body.dark-mode .page-header img {
            border: 2px solid #444;
        }

        body.dark-mode .page-header div[style*="border-radius:50%"] {
            background: #444 !important;
            color: #fff !important;
        }


    </style>
</head>

<body>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="logo">FreshTrack</div>

    <div class="menu">
        <a class="active">📊 Admin Dashboard</a>

        <a href="{{ route('dashboard') }}">
            👤 User Dashboard
        </a>

        <a href="{{ route('calendar') }}">
            📅 Calendar
        </a>
        
        <a href="{{ route('recipes') }}">
            🍲 Recipes
        </a>

        <a href="{{ route('admin.profile.edit') }}">
            ⚙️ Profile Settings
        </a>

        <!-- LOGOUT (CORRECT WAY) -->
        <a href="#"
           onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
            🚪 Logout
        </a>

        <form id="admin-logout-form"
              action="{{ route('logout') }}"
              method="POST"
              style="display:none;">
            @csrf
        </form>
    </div>
</aside>

<main class="main">

    <div class="topbar">
        <button class="hamburger-btn" id="hamburgerBtn" onclick="toggleSidebar()">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

    <div class="page-header">
        <h2>Admin Dashboard</h2>
        <div style="display:flex;gap:12px;align-items:center;">

            <button class="dark-toggle" onclick="toggleDarkMode()">🌙</button>

            @if(auth()->user()->profile_image)
                <img
                    src="{{ asset('storage/' . auth()->user()->profile_image) }}"
                    style="width:35px;height:35px;border-radius:50%;object-fit:cover;"
                >
            @else
                <div style="
                    width:35px;
                    height:35px;
                    border-radius:50%;
                    background:#ddd;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    font-weight:600;
                    color:#333;
                ">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            @endif

            <span>{{ auth()->user()->name ?? 'Admin' }}</span>
        </div>

    </div>

    <div class="stats">
        <div class="stat-card">
            <div>
                <h4>Total Usssers</h4>
                <h1>{{ $totalUsers }}</h1>
            </div> 👥
        </div>
        <div class="stat-card">
            <div>
                <h4>Blocked Uszers</h4>
                <h1>{{ $blockedUsers }}</h1>
            </div> ⛔
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>All Users</h3>
            <input class="search-input" id="searchInput" placeholder="Search users..." onkeyup="searchUsers()">
        </div>

        <table>
            <thead>
                <tr>
                    <th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th>
                </tr>
            </thead>
            <tbody id="usersTable">
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ ucfirst($user->role) }}</td>
                    <td class="{{ $user->is_blocked ? 'status-blocked' : 'status-active' }}">
                        {{ $user->is_blocked ? 'Blocked' : 'Active' }}
                    </td>
                    <td>
                        @if($user->role !== 'admin')
                        <form method="POST" action="{{ route('admin.users.toggle', $user->id) }}">
                            @csrf
                            <button class="btn">{{ $user->is_blocked ? 'Unblock' : 'Block' }}</button>
                        </form>
                        @else — @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</main>

<script>
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-mode');
    }

    function toggleDarkMode() {
        document.body.classList.toggle('dark-mode');
        localStorage.setItem(
            'theme',
            document.body.classList.contains('dark-mode') ? 'dark' : 'light'
        );
    }

    function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const btn = document.getElementById('hamburgerBtn');

    sidebar.classList.toggle('show');
    btn.classList.toggle('active');
    }

    function searchUsers() {
        const v = searchInput.value.toLowerCase();
        document.querySelectorAll("#usersTable tr").forEach(r => {
            r.style.display = r.innerText.toLowerCase().includes(v) ? "" : "none";
        });
    }
</script>

<script>
document.addEventListener('click', function (e) {
    const sidebar = document.getElementById('sidebar');
    const btn = document.getElementById('hamburgerBtn');

    const clickedInsideSidebar = sidebar.contains(e.target);
    const clickedHamburger = btn.contains(e.target);

    if (!clickedInsideSidebar && !clickedHamburger) {
        sidebar.classList.remove('show');
        btn.classList.remove('active');
    }
});
</script>


</body>
</html>
