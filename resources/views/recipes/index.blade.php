<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recipes | FreshTrack</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <!-- APPLY RECIPE DARK MODE ON LOAD -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem('recipe-theme') === 'dark') {
                document.body.classList.add('dark-mode');
            }
        });
    </script>

    <style>
        /* =====================
           PAGE BACKGROUND
        ===================== */
        body.dark-mode {
            background: #121212;
            color: #f1f1f1;
        }

        body.dark-mode .container {
            background: transparent;
        }

        /* =====================
           NAVBAR
        ===================== */
        body.dark-mode .navbar {
            background: #1b3a2f;
            color: #fff;
        }

        /* =====================
           RECIPES GRID
        ===================== */
        .recipes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .recipe-card {
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .recipe-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 35px rgba(0,0,0,0.15);
        }

        body.dark-mode .recipe-card {
            background: #1e1e1e;
            box-shadow: 0 12px 30px rgba(0,0,0,0.6);
        }

        .recipe-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .recipe-body {
            padding: 15px;
        }

        .recipe-body h4 {
            margin: 0 0 8px;
            font-size: 16px;
            color: #3B4953;
        }

        body.dark-mode .recipe-body h4 {
            color: #ffffff;
        }

        .ingredients {
            font-size: 13px;
            color: #555;
            margin-bottom: 10px;
        }

        body.dark-mode .ingredients {
            color: #cccccc;
        }

        .recipe-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .badge-soon {
            background: #FFF1D6;
            color: #9A6A00;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        body.dark-mode .badge-soon {
            background: #3a2f12;
            color: #ffd27a;
        }

        .view-btn {
            text-decoration: none;
            font-weight: bold;
            color: #5A7863;
        }

        body.dark-mode .view-btn {
            color: #9fd3b6;
        }

        /* =====================
           DARK MODE BUTTON
        ===================== */
        .dark-toggle {
            width: 38px;
            height: 38px;
            background: #ffffff;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 6px 14px rgba(0,0,0,0.15);
        }

        body.dark-mode .dark-toggle {
            background: #1e1e1e;
            color: #ffffff;
        }

        /* =====================
           PROFILE IMAGE
        ===================== */
        .profile-img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile-fallback {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #333;
        }

        body.dark-mode .profile-fallback {
            background: #444;
            color: #fff;
        }
    </style>
</head>

<body>

@include('partials.sidebar')

<div class="main" id="main">

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="left" style="display:flex;align-items:center;gap:12px;">
            <span class="hamburger" onclick="toggleSidebar()">☰</span>
            🍲 Recipe Suggestions
        </div>

        <div class="right" style="display:flex;align-items:center;gap:12px;">
            <button class="dark-toggle" onclick="toggleRecipeDarkMode()">🌙</button>

            @if(auth()->user()->profile_image)
                <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" class="profile-img">
            @else
                <div class="profile-fallback">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            @endif

            <span>{{ auth()->user()->name }}</span>
        </div>
    </div>

    <div class="container">

        <h3>Recipes using items expiring soon</h3>

        @if(!empty($message))
            <p>{{ $message }}</p>
        @endif

        <div class="recipes-grid">
            @foreach($recipes as $recipe)
                <div class="recipe-card">
                    <img src="{{ $recipe['image'] }}" alt="{{ $recipe['title'] }}">

                    <div class="recipe-body">
                        <h4>{{ $recipe['title'] }}</h4>

                        <div class="ingredients">
                            Used ingredients:
                            {{ collect($recipe['usedIngredients'])->pluck('name')->join(', ') }}
                        </div>

                        <div class="recipe-footer">
                            <span class="badge-soon">Expiring Soon</span>
                            <a class="view-btn"
                               target="_blank"
                               href="https://spoonacular.com/recipes/{{ Str::slug($recipe['title']) }}-{{ $recipe['id'] }}">
                                View →
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</div>

<!-- SIDEBAR TOGGLE -->
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('main').classList.toggle('shift');
}
</script>

<!-- RECIPE PAGE DARK MODE ONLY -->
<script>
function toggleRecipeDarkMode() {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem(
        'recipe-theme',
        document.body.classList.contains('dark-mode') ? 'dark' : 'light'
    );
}
</script>

</body>
</html>
