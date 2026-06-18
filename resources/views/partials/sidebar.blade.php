<div class="sidebar" id="sidebar">
    <h2>FreshTrack</h2>

    <a href="{{ route('dashboard') }}">📊 Dashboard</a>
    <a href="{{ route('calendar') }}">📅 Calendar</a>
    <a href="{{ route('recipes') }}">🍲 Recipes</a>
    <a href="{{ route('profile.edit') }}">👤 Edit Profile</a>

    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        🚪 Logout
    </a>

    <form id="logout-form" method="POST" action="{{ route('logout') }}">
        @csrf
    </form>
</div>
