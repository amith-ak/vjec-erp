@extends('layouts.blank')

@section('style')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet" />
<style>
    :root {
        --primary: #1a73e8;
        --accent: #2e7d32;
        --background: #f8f9fa;
        --glass-bg: rgba(255, 255, 255, 0.15);
        --glass-border: rgba(255, 255, 255, 0.10);
        --text-primary: #202124;
        --text-secondary: #5f6368;
        --shadow: 0 8px 32px rgba(0, 0, 0, 0.10);
        --card-radius: 24px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    html[data-bs-theme="dark"] {
        --background: #0f121a;
        --glass-bg: rgba(30, 35, 48, 0.38);
        --glass-border: rgba(255, 255, 255, 0.07);
        --text-primary: #e8eaed;
        --text-secondary: #9aa0a6;
        --shadow: 0 8px 32px rgba(0, 0, 0, 0.55);
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background: linear-gradient(135deg, #e8ecef, #ffffff);
        color: var(--text-primary);
        margin: 0;
        overflow-x: hidden;
        transition: background 0.4s ease;
    }

    html[data-bs-theme="dark"] body {
        background: linear-gradient(135deg, #0d1117, #161b22);
    }

    /* ── Calendar wrapper ──────────────────────────────────────── */
    .calendar-wrapper {
        max-width: 1100px;
        margin: 3rem auto;
        padding: 2rem;
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        border-radius: var(--card-radius);
        backdrop-filter: blur(20px);
        box-shadow: var(--shadow);
        transition: var(--transition);
        animation: fadeIn 0.5s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .calendar-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        gap: 1rem;
    }

    .calendar-header h4 {
        font-size: 2.25rem;
        font-weight: 700;
        margin: 0;
        background: linear-gradient(to right, var(--primary), var(--accent));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: slideInLeft 0.6s ease-out;
    }

    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }

    /* ── Pill switch with icons ────────────────────────────────── */
    .pill-switch {
        background: rgba(255, 255, 255, 0.20);
        border-radius: 40px;
        display: flex;
        gap: 8px;
        padding: 6px;
        backdrop-filter: blur(10px);
        transition: var(--transition);
    }

    html[data-bs-theme="dark"] .pill-switch {
        background: rgba(255, 255, 255, 0.06);
    }

    .pill-btn {
        border: none;
        background: transparent;
        padding: 8px 20px 8px 44px;          /* ← more left padding for icon */
        border-radius: 40px;
        font-weight: 500;
        color: var(--text-secondary);
        cursor: pointer;
        transition: var(--transition);
        position: relative;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pill-btn:hover {
        background: rgba(255, 255, 255, 0.30);
        color: var(--text-primary);
    }

    html[data-bs-theme="dark"] .pill-btn:hover {
        background: rgba(255, 255, 255, 0.11);
    }

    .pill-btn.active {
        background: var(--primary);
        color: white;
        box-shadow: 0 4px 12px rgba(26, 115, 232, 0.30);
        transform: scale(1.05);
    }

    /* Month button icon (chevron left + right = month change) */
    .pill-btn[data-view="month"]::before {
        content: "\2039 \203A";           /* ‹ ›  (single chevrons) */
        position: absolute;
        left: 16px;
        font-size: 1.1rem;
        font-weight: bold;
        opacity: 0.9;
    }

    /* Year button icon (double chevrons or calendar symbol) */
    .pill-btn[data-view="year"]::before {
        content: "⟨⟩";                     /* « »  (double angle) or use calendar emoji 📅 */
        /* content: "📅"; */               /* ← emoji alternative */
        position: absolute;
        left: 16px;
        font-size: 1.15rem;
        opacity: 0.9;
    }

    html[data-bs-theme="dark"] .pill-btn::before {
        opacity: 0.85;
    }

    /* ── Selects ───────────────────────────────────────────────── */
    .selects select {
        appearance: none;
        background: rgba(255, 255, 255, 0.20);
        border: none;
        border-radius: 12px;
        padding: 10px 16px;
        color: var(--text-primary);
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
    }

    html[data-bs-theme="dark"] .selects select {
        background: rgba(255, 255, 255, 0.07);
    }

    .selects select:hover {
        background: rgba(255, 255, 255, 0.30);
        transform: translateY(-2px);
    }

    html[data-bs-theme="dark"] .selects select:hover {
        background: rgba(255, 255, 255, 0.14);
    }

    /* ── Month grid pills ──────────────────────────────────────── */
    .month-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 1rem;
        margin-top: 2rem;
    }

    .month-pill {
        background: rgba(255, 255, 255, 0.25);
        padding: 1.25rem;
        text-align: center;
        border-radius: 16px;
        cursor: pointer;
        font-weight: 600;
        color: var(--text-primary);
        transition: var(--transition);
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
    }

    html[data-bs-theme="dark"] .month-pill {
        background: rgba(255, 255, 255, 0.07);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.45);
    }

    .month-pill:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-4px) scale(1.03);
        box-shadow: 0 8px 24px rgba(26, 115, 232, 0.30);
    }

    /* ── FullCalendar base ─────────────────────────────────────── */
    .fc {
        background: rgba(255, 255, 255, 0.90);
        border-radius: 20px;
        padding: 1.5rem;
        transition: var(--transition);
        animation: fadeIn 0.5s ease-out 0.3s both;
    }

    html[data-bs-theme="dark"] .fc {
        background: rgba(37, 43, 53, 1);
    }

    .fc .fc-toolbar-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .fc .fc-button {
        background: linear-gradient(145deg, rgba(26, 115, 232, 0.30), rgba(26, 115, 232, 0.15)) !important;
        border: 1px solid rgba(255, 255, 255, 0.20) !important;
        border-radius: 16px !important;
        padding: 10px !important;
        font-size: 0 !important;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(12px) !important;
        transition: var(--transition);
    }

    html[data-bs-theme="dark"] .fc .fc-button {
        background: linear-gradient(145deg, rgba(26, 115, 232, 0.22), rgba(26, 115, 232, 0.10)) !important;
        border-color: rgba(100, 150, 255, 0.16) !important;
    }

    .fc .fc-button:hover {
        background: linear-gradient(145deg, rgba(26, 115, 232, 0.40), rgba(26, 115, 232, 0.25)) !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(26, 115, 232, 0.30);
    }

    html[data-bs-theme="dark"] .fc .fc-button:hover {
        box-shadow: 0 4px 16px rgba(26, 115, 232, 0.40);
    }

    .fc .fc-prev-button::before,
    .fc .fc-next-button::before {
        content: '';
        display: block;
        width: 12px;
        height: 12px;
        border: 2px solid var(--text-primary);
        border-width: 2px 2px 0 0;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-135deg);
    }

    .fc .fc-next-button::before {
        transform: translate(-50%, -50%) rotate(45deg);
    }

    .fc .fc-today-button::before {
        content: '';
        display: block;
        width: 16px;
        height: 16px;
        border-radius: 4px;
        background: var(--text-primary);
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    /* ── Holidays ──────────────────────────────────────────────── */
    .fc .fc-event {
        background: linear-gradient(145deg, rgba(46, 125, 50, 0.30), rgba(46, 125, 50, 0.15));
        border: 1px solid rgba(255, 255, 255, 0.20);
        border-radius: 12px;
        padding: 6px 12px;
        font-size: 0.9rem;
        font-weight: 500;
        color: var(--text-primary);
        backdrop-filter: blur(15px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        /* transition: var(--transition); */
    }

    html[data-bs-theme="dark"] .fc .fc-event {
        background: linear-gradient(145deg, rgba(46, 125, 50, 0.48), rgba(46, 125, 50, 0.28));
        border-color: rgba(100, 180, 110, 0.28);
        color: #e8ffe8;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.50);
    }

    .fc .fc-event:hover {
        background: linear-gradient(145deg, rgba(46, 125, 50, 0.40), rgba(46, 125, 50, 0.25));
        /* transform: scale(1.03); */
        box-shadow: 0 8px 24px rgba(46, 125, 50, 0.30);
    }

    html[data-bs-theme="dark"] .fc .fc-event:hover {
        background: linear-gradient(145deg, rgba(46, 125, 50, 0.60), rgba(46, 125, 50, 0.45));
        box-shadow: 0 8px 28px rgba(46, 125, 50, 0.40);
    }

    .d-none {
        display: none;
    }
</style>
@endsection

@section('content')
<div class="calendar-wrapper">
    <div class="calendar-header">
        <h4>Holiday Calendar</h4>
        <div class="pill-switch">
            <button id="monthBtn" class="pill-btn active">Month View</button>
            <button id="yearBtn" class="pill-btn">Year View</button>
        </div>
        <div class="selects d-none" id="yearMonthSelectors">
            <select id="yearSelect">
                @for ($i = now()->year - 5; $i <= now()->year + 5; $i++)
                    <option value="{{ $i }}" {{ $i == now()->year ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
        </div>
    </div>

    <div id="calendar"></div>

    <div id="monthGridView" class="month-grid d-none">
        @foreach(range(1, 12) as $month)
            <div class="month-pill" data-month="{{ $month - 1 }}">
                {{ \Carbon\Carbon::create()->month($month)->format('F') }}
            </div>
        @endforeach
    </div>
</div>
@endsection

@section('custom-scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const yearBtn = document.getElementById('yearBtn');
    const monthBtn = document.getElementById('monthBtn');
    const selectors = document.getElementById('yearMonthSelectors');
    const yearSelect = document.getElementById('yearSelect');
    const monthGridView = document.getElementById('monthGridView');
    const monthPills = document.querySelectorAll('.month-pill');

    let selectedDate = new Date();

    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        events: "{{ route('holiday.events') }}",
        headerToolbar: {
            left: 'prev,next,today',
            center: 'title',
            right: ''
        },
        dayMaxEvents: true,
        eventDidMount: function(info) {
            info.el.classList.add('fc-event');
        }
    });

    calendar.render();

    // View switch: Year View
    yearBtn.addEventListener('click', () => {
        yearBtn.classList.add('active');
        monthBtn.classList.remove('active');
        selectors.classList.remove('d-none');
        calendarEl.classList.add('d-none');
        monthGridView.classList.remove('d-none');
        monthGridView.style.animation = 'fadeIn 0.5s ease-out';
    });

    // View switch: Month View
    monthBtn.addEventListener('click', () => {
        monthBtn.classList.add('active');
        yearBtn.classList.remove('active');
        selectors.classList.add('d-none');
        calendarEl.classList.remove('d-none');
        monthGridView.classList.add('d-none');
        calendar.gotoDate(selectedDate);
        calendarEl.style.animation = 'fadeIn 0.5s ease-out';
    });

    // Handle month pill click
    monthPills.forEach(pill => {
        pill.addEventListener('click', () => {
            const year = parseInt(yearSelect.value);
            const month = parseInt(pill.dataset.month);
            selectedDate = new Date(year, month, 1);
            calendar.gotoDate(selectedDate);
            monthBtn.click();
            calendarEl.style.animation = 'slideInLeft 0.4s ease-out';
        });
    });
});
</script>
@endsection