<!DOCTYPE html>
<html>
<head>
    <title>Profile | FreshTrack</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <!-- 🔹 DARK MODE (PAGE-ONLY) -->
    <style>
        body.dark-mode {
            background: #121212;
            color: #f1f1f1;
        }

        body.dark-mode .navbar,
        body.dark-mode .sidebar {
            background: #1b3a2f;
        }

        body.dark-mode .list-box {
            background: #1e1e1e;
            color: #fff;
        }

        body.dark-mode input {
            background: #2a2a2a;
            color: #fff;
            border: 1px solid #444;
        }

        body.dark-mode label {
            color: #ccc;
        }

        body.dark-mode .delete-btn {
            background: #3b4953;
        }

        /* Dark toggle button (same look as dashboard) */
        .dark-toggle {
            width: 38px;
            height: 38px;
            background: #fff;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 18px;
            box-shadow: 0 6px 14px rgba(0,0,0,0.15);
        }

        body.dark-mode .dark-toggle {
            background: #1e1e1e;
            color: #fff;
        }

        /* Make disabled email input look like normal input */
        body.dark-mode input[disabled] {
            background: #2a2a2a !important;
            color: #fff !important;
            border: 1px solid #444 !important;
            opacity: 1 !important;
            cursor: not-allowed;
        }

        input[disabled] {
            background: #fff !important;
            color: #000 !important;
            border: 1px solid #ddd !important;
            opacity: 1 !important;
        }


    </style>
</head>

<body>

@include('partials.loader')
@include('partials.sidebar')

<div class="main" id="main">

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="left">
            <span class="hamburger" onclick="toggleSidebar()">☰</span>
            Profile
        </div>

        <div class="right" style="display:flex;gap:12px;align-items:center;">
            <!-- 🌙 Dark Mode Button -->
            <button class="dark-toggle" onclick="toggleDarkMode()">🌙</button>
            {{ auth()->user()->name }}
        </div>
    </div>

    <div class="container">

        <div class="list-box" style="max-width:500px;margin:auto;">
            <h3>User Profile</h3>

            @if(session('success'))
                <p style="color:green;">{{ session('success') }}</p>
            @endif

            <form method="POST"
                  action="{{ route('profile.update') }}"
                  enctype="multipart/form-data">
                @csrf

                <div style="text-align:center;margin-bottom:20px;">
                    @if(auth()->user()->profile_image)
                        <img src="{{ asset('storage/' . auth()->user()->profile_image) }}"
                             style="width:100px;height:100px;border-radius:50%;object-fit:cover;">
                    @else
                        <div style="
                            width:100px;
                            height:100px;
                            border-radius:50%;
                            background:#ddd;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            margin:auto;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif

                    <input type="file" name="profile_image" accept="image/*">
                </div>

                <label>Name</label>
                <input type="text"
                       name="name"
                       value="{{ auth()->user()->name }}"
                       required
                       style="width:100%;margin-bottom:15px;padding:10px;">

                <label>Email</label>
                <input type="email"
                       value="{{ auth()->user()->email }}"
                       disabled
                       style="width:100%;margin-bottom:15px;padding:10px;background:#eee;">

                <label>New Password (optional)</label>
                <input type="password"
                       name="password"
                       style="width:100%;margin-bottom:15px;padding:10px;">

                <label>Confirm Password</label>
                <input type="password"
                       name="password_confirmation"
                       style="width:100%;margin-bottom:20px;padding:10px;">

                <button class="delete-btn" type="submit">
                    Save Changes
                </button>
            </form>
        </div>

    </div>
</div>

<!-- =====================
     JS
===================== -->
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('main').classList.toggle('shift');
}

/* Dark mode persistence */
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

window.addEventListener('load', function () {
    const loader = document.getElementById('page-loader');
    loader.style.opacity = '0';
    setTimeout(() => loader.style.display = 'none', 600);
});
</script>

</body>
</html>
