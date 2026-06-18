<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Profile | FreshTrack</title>

    <style>
        :root {
            --bg-color: #eef5dc;
            --card-bg: #ffffff;
            --text-color: #222;
            --muted-text: #777;
            --accent: #5f7f6b;
            --border-color: #e0e0e0;
        }

        body.dark-mode {
            --bg-color: #121212;
            --card-bg: #1e1e1e;
            --text-color: #f1f1f1;
            --muted-text: #aaa;
            --accent: #7fbf9b;
            --border-color: #2a2a2a;
        }

        * {
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            margin: 0;
            background: var(--bg-color);
            color: var(--text-color);
        }

        /* ===== Dark toggle ===== */
        .dark-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--card-bg);
            border: none;
            padding: 8px 12px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        body.dark-mode .dark-toggle {
            background: #000;
            color: #fff;
        }

        /* ===== Profile Card ===== */
        .profile-container {
            max-width: 540px;
            margin: 60px auto;
            background: var(--card-bg);
            padding: 32px;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        h2 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        /* ===== Back Button ===== */
        .back-btn {
            display: inline-block;
            margin-bottom: 18px;
            background: transparent;
            color: var(--accent);
            border: 1px solid var(--accent);
            padding: 6px 14px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
        }

        .back-btn:hover {
            background: var(--accent);
            color: #fff;
        }

        /* ===== Header ===== */
        .profile-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
        }

        .profile-header img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
        }

        .avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 600;
            color: #333;
        }

        body.dark-mode .avatar {
            background: #333;
            color: #fff;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            color: var(--muted-text);
        }

        input {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 18px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--card-bg);
            color: var(--text-color);
        }

        input:focus {
            border-color: var(--accent);
            outline: none;
        }

        button[type="submit"] {
            background: var(--accent);
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 15px;
        }

        .success {
            background: #e6f6ec;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 18px;
            color: #155724;
        }

        body.dark-mode .success {
            background: #1e3a2a;
            color: #a6f0c6;
        }
    </style>
</head>

<body>

<button class="dark-toggle" onclick="toggleDarkMode()">🌙</button>

<div class="profile-container">

    <!-- BACK BUTTON -->
    <a href="{{ route('admin.dashboard') }}" class="back-btn">← Back to Dashboard</a>

    <h2>Admin Profile</h2>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="profile-header">
        @if(auth()->user()->profile_image)
            <img src="{{ asset('storage/' . auth()->user()->profile_image) }}">
        @else
            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        @endif

        <div>
            <strong>{{ auth()->user()->name }}</strong><br>
            <small style="color:var(--muted-text);">
                {{ auth()->user()->email }}
            </small>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
        @csrf

        <label>Name</label>
        <input type="text" name="name" value="{{ auth()->user()->name }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ auth()->user()->email }}" required>

        <label>Profile Image</label>
        <input type="file" name="profile_image">

        <label>New Password (optional)</label>
        <input type="password" name="password">

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation">

        <button type="submit">Update Profile</button>
    </form>

</div>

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
</script>

</body>
</html>
