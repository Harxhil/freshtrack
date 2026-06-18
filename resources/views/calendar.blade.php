@php
use App\Models\Item;
use Carbon\Carbon;

$today = Carbon::today();
$year = now()->year;
$month = now()->month;

$firstDay = Carbon::create($year, $month, 1);
$daysInMonth = $firstDay->daysInMonth;
$startDay = $firstDay->dayOfWeek;

/* Fetch items */
$items = Item::where('user_id', auth()->id())->get()->groupBy(function ($item) {
    return Carbon::parse($item->expiry_date)->format('Y-m-d');
});
@endphp

<!DOCTYPE html>
<html>
<head>
    <title>Calendar | FreshTrack</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/calendar.css') }}">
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
            Calendar
        </div>

        <div class="right" style="display:flex;align-items:center;gap:12px;">
            <!-- 🌙 DARK MODE TOGGLE (ADDED) -->
            <button
                onclick="toggleDarkMode()"
                style="
                    background: var(--card-bg);
                    border: none;
                    padding: 6px 10px;
                    border-radius: 10px;
                    cursor: pointer;
                "
            >🌙</button>

            <span>{{ auth()->user()->name }}</span>
        </div>
    </div>

    <!-- CALENDAR -->
    <div class="calendar-container">
        <h2>{{ now()->format('F Y') }}</h2>

        <div class="calendar-grid">

            {{-- Day headers --}}
            @foreach(['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                <div class="day-header">{{ strtoupper($day) }}</div>
            @endforeach

            {{-- Empty cells --}}
            @for($i = 0; $i < $startDay; $i++)
                <div class="calendar-cell empty"></div>
            @endfor

            {{-- Days --}}
            @for($day = 1; $day <= $daysInMonth; $day++)
                @php
                    $currentDate = Carbon::create($year, $month, $day);
                    $dateKey = $currentDate->format('Y-m-d');
                    $bg = '';

                    if ($items->has($dateKey)) {
                        if ($currentDate->isSameDay($today)) {
                            $bg = 'expired';
                        } elseif ($currentDate->between($today->copy()->addDay(), $today->copy()->addDays(7))) {
                            $bg = 'soon';
                        } elseif ($currentDate->gt($today->copy()->addDays(7))) {
                            $bg = 'safe';
                        }
                    }
                @endphp

                <div class="calendar-cell {{ $bg }}">
                    <div class="date-number">{{ $day }}</div>

                    @if($items->has($dateKey))
                        @foreach($items[$dateKey] as $food)
                            <div class="food-name">{{ $food->name }}</div>
                        @endforeach
                    @endif
                </div>
            @endfor

        </div>
    </div>
</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('main').classList.toggle('shift');
}
</script>

<!-- 🌙 DARK MODE SCRIPT (ADDED) -->
<script>
    // Apply saved theme on load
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

<script>
window.addEventListener('load', function () {
    const loader = document.getElementById('page-loader');
    loader.style.opacity = '0';
    loader.style.transition = 'opacity 0.6s ease';

    setTimeout(() => {
        loader.style.display = 'none';
    }, 600);
});
</script>

</body>
</html>
