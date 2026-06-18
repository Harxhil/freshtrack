@php
use App\Models\Item;
use Carbon\Carbon;

$today = Carbon::today();

/* Auto-delete expired items */
Item::where('user_id', auth()->id())
    ->whereDate('expiry_date', '<', $today)
    ->delete();

/* Fetch items */
$items = Item::where('user_id', auth()->id())->get();

/* Counts */
$total = $items->count();

$expired = $items->filter(fn($i) =>
    Carbon::parse($i->expiry_date)->isSameDay($today)
)->count();

$soon = $items->filter(fn($i) =>
    Carbon::parse($i->expiry_date)
        ->between($today->copy()->addDay(), $today->copy()->addDays(7))
)->count();

$safe = $items->filter(fn($i) =>
    Carbon::parse($i->expiry_date)->gt($today->copy()->addDays(7))
)->count();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | FreshTrack</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

@include('partials.loader')
@include('partials.sidebar')

<!-- MAIN -->
<div class="main" id="main">

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="left">
            <span class="hamburger" onclick="toggleSidebar()">☰</span>
            Dashboard
        </div>

        <!-- ✅ FIXED RIGHT SECTION -->
        <div class="right" style="display:flex;align-items:center;gap:12px;">
            <button class="dark-toggle" onclick="toggleDarkMode()">🌙</button>
            <span>{{ auth()->user()->name }}</span>
        </div>
    </div>

    <div class="container">

        <!-- STATS -->
        <div class="stats">

            <div class="stat-card stat-total">
                <div class="stat-left">
                    <h4>Total Items</h4>
                    <div class="value">{{ $total }}</div>
                </div>
                <div class="stat-icon">📦</div>
            </div>

            <div class="stat-card stat-expired">
                <div class="stat-left">
                    <h4>Expired Today</h4>
                    <div class="value">{{ $expired }}</div>
                </div>
                <div class="stat-icon">🗑️</div>
            </div>

            <div class="stat-card stat-soon">
                <div class="stat-left">
                    <h4>Expiring Soon</h4>
                    <div class="value">{{ $soon }}</div>
                </div>
                <div class="stat-icon">⏳</div>
            </div>

            <div class="stat-card stat-safe">
                <div class="stat-left">
                    <h4>Safe</h4>
                    <div class="value">{{ $safe }}</div>
                </div>
                <div class="stat-icon">✔️</div>
            </div>

        </div>

        <!-- ADD ITEM -->
        <div class="add-box">
            <h3>Add Food Item</h3>

            <form class="add-form" method="POST" action="{{ route('items.store') }}">
                @csrf
                <input type="text" name="name" placeholder="Food name" required>
                <input type="date" name="expiry_date" required>
                <input type="number" name="quantity" value="1" min="1" required>
                <button type="submit">Add</button>
            </form>
        </div>

        <!-- FOOD LIST -->
        <div class="list-box">
            <h3>Your Food Items</h3>

            @if($items->isEmpty())
                <p>No items added yet.</p>
            @endif

            @foreach($items as $item)
                @php
                    $exp = Carbon::parse($item->expiry_date);

                    if ($exp->isSameDay($today)) {
                        $bg = 'bg-expired';
                        $label = 'Expired Today';
                    } elseif ($exp->between($today->copy()->addDay(), $today->copy()->addDays(7))) {
                        $bg = 'bg-soon';
                        $label = 'Expiring Soon';
                    } else {
                        $bg = 'bg-safe';
                        $label = 'Safe';
                    }
                @endphp

                <div class="food-card {{ $bg }}">
                    <div class="food-info">
                        <h4>{{ $item->name }}</h4>
                        <span>
                            Expiry: {{ $exp->format('d M Y') }} · Qty: {{ $item->quantity }}
                        </span><br>
                        <span class="badge">{{ $label }}</span>
                    </div>

                    <form method="POST" action="{{ route('items.destroy', $item) }}">
                        @csrf
                        @method('DELETE')
                        <button class="delete-btn">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>

    </div>
</div>

<!-- JS -->
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('main').classList.toggle('shift');
}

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
    if (loader) {
        loader.style.opacity = '0';
        setTimeout(() => loader.style.display = 'none', 600);
    }
});
</script>

</body>
</html>
