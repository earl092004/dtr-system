<x-app-layout>

<x-slot name="header">
<div class="flex justify-between items-center">
<div>
<p class="text-xs font-semibold tracking-[0.2em] uppercase text-indigo-400 mb-1">Admin Dashboard</p>
<h1 class="text-2xl font-bold text-gray-900">
Welcome back, {{ auth()->user()->name }} 👋
</h1>
<p class="text-sm text-gray-400 mt-1">
📅 {{ now()->format('l, F d, Y') }}
</p>
</div>
</div>
</x-slot>

<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap');

* { font-family: 'DM Sans', sans-serif; }
.font-mono, .worked-timer, .remaining-timer { font-family: 'JetBrains Mono', monospace !important; }

.dash-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #f0f0f0;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 16px rgba(0,0,0,0.04);
    transition: box-shadow 0.2s, transform 0.2s;
}
.dash-card:hover { box-shadow: 0 4px 24px rgba(79,70,229,0.10); }
.dash-card-link:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(79,70,229,0.13); }

.stat-card {
    border-radius: 16px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border: 1px solid transparent;
    transition: box-shadow 0.2s, transform 0.2s;
}
.stat-card:hover { transform: translateY(-2px); }

.section-title {
    font-size: 1.05rem;
    font-weight: 700;
    letter-spacing: -0.01em;
    color: #111827;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 1.25rem;
}
.section-title::before {
    content: '';
    display: block;
    width: 4px;
    height: 20px;
    border-radius: 2px;
    background: linear-gradient(to bottom, #6366f1, #8b5cf6);
    flex-shrink: 0;
}

.badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 10px;
    border-radius: 99px;
    font-size: 0.78rem;
    font-weight: 600;
    letter-spacing: 0.01em;
}
.badge-green  { background: #dcfce7; color: #16a34a; }
.badge-blue   { background: #dbeafe; color: #1d4ed8; }
.badge-red    { background: #fee2e2; color: #dc2626; }
.badge-orange { background: #ffedd5; color: #ea580c; }

.progress-bar-track {
    background: #f3f4f6;
    border-radius: 99px;
    height: 8px;
    overflow: hidden;
}
.progress-bar-fill {
    height: 100%;
    border-radius: 99px;
    background: linear-gradient(90deg, #4f46e5, #7c3aed);
    transition: width 1s linear;
}

.table-head th {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #6b7280;
    padding: 12px 16px;
    background: #f9fafb;
    border-bottom: 1px solid #f0f0f0;
}
.table-row td {
    padding: 14px 16px;
    font-size: 0.88rem;
    color: #374151;
    border-bottom: 1px solid #f9fafb;
}
.table-row:last-child td { border-bottom: none; }
.table-row:hover td { background: #fafafe; }

.activity-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #f3f4f6;
}
.activity-item:last-child { border-bottom: none; }

.leaderboard-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 6px;
    background: #f9fafb;
    transition: background 0.15s;
}
.leaderboard-row:hover { background: #f0f0ff; }
.leaderboard-row.gold   { background: linear-gradient(90deg, #fef9c3, #fefce8); }
.leaderboard-row.silver { background: linear-gradient(90deg, #f1f5f9, #f8fafc); }
.leaderboard-row.bronze { background: linear-gradient(90deg, #fff7ed, #fffbf5); }

.timer-pill {
    background: #f3f4f6;
    border-radius: 8px;
    padding: 4px 10px;
    font-size: 0.82rem;
    font-weight: 600;
    color: #374151;
    letter-spacing: 0.04em;
}

.action-card {
    border-radius: 16px;
    padding: 1.5rem;
    border: 1px solid #f0f0f0;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    text-decoration: none;
    transition: box-shadow 0.2s, transform 0.2s, border-color 0.2s;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
.action-card:hover {
    transform: translateY(-3px);
    border-color: #c7d2fe;
    box-shadow: 0 8px 28px rgba(99,102,241,0.12);
}
.action-card:hover .action-icon { transform: scale(1.15); }
.action-icon { transition: transform 0.2s; font-size: 2rem; }

.empty-state {
    text-align: center;
    padding: 2.5rem 1rem;
    color: #9ca3af;
}
.empty-state .empty-icon { font-size: 2.5rem; margin-bottom: 0.5rem; }
.empty-state p { font-size: 0.875rem; }
</style>

<div class="py-10 bg-gray-50 min-h-screen">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── TODAY'S OVERVIEW ── --}}
    <div class="mb-10">
        <div class="section-title" style="font-size:1.15rem">Today's Overview</div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            <div class="stat-card" style="background:#fff; border-color:#e5e7eb; box-shadow:0 1px 3px rgba(0,0,0,0.05)">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Total Employees</p>
                    <p class="text-4xl font-bold text-gray-900">{{ $employees }}</p>
                </div>
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl" style="background:#f3f4f6">👥</div>
            </div>

            <div class="stat-card" style="background: linear-gradient(135deg,#f0fdf4,#fff); border-color:#bbf7d0; box-shadow:0 1px 8px rgba(22,163,74,0.07)">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-green-500 mb-1">Present Today</p>
                    <p class="text-4xl font-bold text-green-600">{{ $present ?? 0 }}</p>
                </div>
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl" style="background:#dcfce7">✅</div>
            </div>

            <div class="stat-card" style="background: linear-gradient(135deg,#fff7ed,#fff); border-color:#fed7aa; box-shadow:0 1px 8px rgba(234,88,12,0.07)">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-orange-500 mb-1">Late Today</p>
                    <p class="text-4xl font-bold text-orange-500">{{ $late ?? 0 }}</p>
                </div>
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl" style="background:#ffedd5">⏰</div>
            </div>

            <a href="/admin/pending-users" class="stat-card dash-card-link" style="background: linear-gradient(135deg,#eef2ff,#fff); border-color:#c7d2fe; box-shadow:0 1px 8px rgba(99,102,241,0.08); text-decoration:none">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-indigo-500 mb-1">Pending Approvals</p>
                    <p class="text-4xl font-bold text-indigo-600">{{ $pending }}</p>
                    <p class="text-xs text-indigo-400 mt-1">awaiting review →</p>
                </div>
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl" style="background:#e0e7ff">⚙️</div>
            </a>

        </div>
    </div>

    {{-- ── ADMIN ACTIONS ── --}}
    <div class="mb-10">
        <div class="section-title">Admin Actions</div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <a href="{{ route('admin.employees') }}" class="action-card">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Employees</p>
                    <h3 class="font-semibold text-gray-900 text-base">Manage Employees</h3>
                    <p class="text-sm text-gray-500 mt-0.5">View and manage employee accounts</p>
                </div>
                <div class="action-icon">👤</div>
            </a>

            <a href="/admin/reports" class="action-card">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Reporting</p>
                    <h3 class="font-semibold text-gray-900 text-base">Attendance Reports</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Generate and export attendance reports</p>
                </div>
                <div class="action-icon">📊</div>
            </a>

        </div>
    </div>

    {{-- ── ATTENDANCE OVERVIEW + LIVE ACTIVITY ── --}}
    <div class="mb-10">
        <div class="section-title">Attendance Overview</div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            <div class="dash-card lg:col-span-2 p-6">
                <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-4">Weekly Attendance</p>
                <canvas id="attendanceChart" height="110"></canvas>
            </div>

            <div class="dash-card p-6">
                <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-4">Live Activity</p>
                <div id="activity-feed" class="max-h-72 overflow-y-auto">
                    @forelse($recentAttendance as $activity)
                        <div class="activity-item">
                            <div class="text-sm text-gray-700 leading-tight">
                                <span class="font-semibold text-gray-900">{{ $activity->user->name }}</span>
                                <br>
                                <span class="text-xs text-gray-400">{{ $activity->time_out ? 'clocked out' : 'clocked in' }}</span>
                            </div>
                            <span class="text-xs font-mono text-gray-400">{{ $activity->time_in ?? $activity->time_out }}</span>
                        </div>
                    @empty
                        <div class="empty-state">
                            <div class="empty-icon">📭</div>
                            <p>No recent activity</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    {{-- ── LEADERBOARD ── --}}
    <div class="mb-10">
        <div class="section-title">Attendance Leaderboard</div>
        <div class="dash-card p-6">
            @foreach($leaderboard as $index => $emp)
                <div class="leaderboard-row {{ $index == 0 ? 'gold' : ($index == 1 ? 'silver' : ($index == 2 ? 'bronze' : '')) }}">
                    <div class="flex items-center gap-3">
                        <span class="text-xl w-7 text-center">
                            @if($index == 0) 🥇
                            @elseif($index == 1) 🥈
                            @elseif($index == 2) 🥉
                            @else <span class="text-sm text-gray-400 font-bold">#{{ $index + 1 }}</span>
                            @endif
                        </span>
                        <span class="text-sm font-semibold text-gray-800">{{ $emp['name'] }}</span>
                    </div>
                    <span class="text-sm font-bold" style="color:#4f46e5">{{ $emp['rate'] }}%</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ── CURRENTLY WORKING ── --}}
    <div class="mb-10">
        <div class="section-title" style="--accent:#10b981">Currently Working Employees</div>
        <style>.section-title + * { --ignore: 0 }</style>
        {{-- re-use section-title but swap accent color via override --}}
        <div class="dash-card overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="table-head">
                        <th>Employee</th>
                        <th>Time In</th>
                        <th>Worked</th>
                        <th>Progress</th>
                        <th>Remaining</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($currentWorkers as $work)
                        <tr class="table-row">
                            <td class="font-semibold text-gray-900">{{ $work->user->name }}</td>
                            <td class="font-mono text-sm text-gray-500">{{ $work->time_in }}</td>
                            <td>
                                <span class="timer-pill worked-timer"
                                    data-time="{{ \Carbon\Carbon::parse($work->date.' '.$work->time_in)->toIso8601String() }}">
                                    00:00:00
                                </span>
                            </td>
                            <td style="min-width:140px">
                                <div class="progress-bar-track">
                                    <div class="progress-bar-fill work-progress"
                                        data-time="{{ \Carbon\Carbon::parse($work->date.' '.$work->time_in)->toIso8601String() }}"
                                        style="width:0%">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="timer-pill remaining-timer"
                                    data-time="{{ \Carbon\Carbon::parse($work->date.' '.$work->time_in)->toIso8601String() }}">
                                    00:00:00
                                </span>
                            </td>
                            <td><span class="badge badge-green">● Working</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon">😴</div>
                                    <p>No employees currently clocked in.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── WORKFORCE STATUS ── --}}
    <div class="mb-10">
        <div class="section-title">Employee Workforce Status</div>
        <div class="dash-card overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="table-head">
                        <th>Employee</th>
                        <th>Time In</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employeeStatus as $emp)
                        <tr class="table-row">
                            <td class="font-semibold text-gray-900">{{ $emp['name'] }}</td>
                            <td class="font-mono text-sm text-gray-500">{{ $emp['time_in'] ?? '—' }}</td>
                            <td>
                                @if($emp['status'] == 'Working')
                                    <span class="badge badge-green">✓ Working</span>
                                @elseif($emp['status'] == 'Finished')
                                    <span class="badge badge-blue">✓ Finished</span>
                                @elseif($emp['status'] == 'Absent')
                                    <span class="badge badge-red">✗ Absent</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── LATE EMPLOYEES ── --}}
    <div class="mb-10">
        <div class="section-title">Late Employees Today</div>
        <div class="dash-card overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="table-head">
                        <th>Employee</th>
                        <th>Time In</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lateEmployees as $late)
                        <tr class="table-row">
                            <td class="font-semibold text-gray-900">{{ $late->user->name }}</td>
                            <td class="font-mono text-sm text-gray-500">{{ $late->time_in }}</td>
                            <td><span class="badge badge-orange">⏰ Late</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty-state">
                                    <div class="empty-icon">🎉</div>
                                    <p>No employees arrived late today.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</div>

{{-- ════════════════════════════════════════ --}}
{{-- JS — all original logic preserved below --}}
{{-- ════════════════════════════════════════ --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>

// ── Chart ──────────────────────────────────────────
const ctx = document.getElementById('attendanceChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($weeklyLabels) !!},
        datasets: [{
            label: 'Employees Present',
            data: {!! json_encode($weeklyPresent) !!},
            backgroundColor: (context) => {
                const chart = context.chart;
                const {ctx: c, chartArea} = chart;
                if (!chartArea) return '#6366f1';
                const gradient = c.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                gradient.addColorStop(0, '#818cf8');
                gradient.addColorStop(1, '#4f46e5');
                return gradient;
            },
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1e1b4b',
                titleFont: { family: 'DM Sans', size: 12 },
                bodyFont: { family: 'DM Sans', size: 13 },
                padding: 10,
                cornerRadius: 8,
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1, font: { family: 'DM Sans', size: 11 }, color: '#9ca3af' },
                grid: { color: '#f3f4f6' },
                border: { display: false }
            },
            x: {
                ticks: { font: { family: 'DM Sans', size: 11 }, color: '#9ca3af' },
                grid: { display: false },
                border: { display: false }
            }
        }
    }
});

// ── Timers ─────────────────────────────────────────
const requiredHours = {{ config('attendance.required_hours') }};
const requiredSeconds = requiredHours * 3600;

function pad(n){ return String(n).padStart(2,'0'); }

function formatSeconds(secs){
    const h = Math.floor(secs / 3600);
    const m = Math.floor((secs % 3600) / 60);
    const s = secs % 60;
    return `${pad(h)}:${pad(m)}:${pad(s)}`;
}

function updateTimers(){
    const now = Date.now();

    document.querySelectorAll('.worked-timer').forEach(el => {
        const diff = Math.floor((now - new Date(el.dataset.time).getTime()) / 1000);
        el.textContent = formatSeconds(Math.max(diff, 0));
    });

    document.querySelectorAll('.remaining-timer').forEach(el => {
        const worked = Math.floor((now - new Date(el.dataset.time).getTime()) / 1000);
        el.textContent = formatSeconds(Math.max(requiredSeconds - worked, 0));
    });

    document.querySelectorAll('.work-progress').forEach(el => {
        const worked = (now - new Date(el.dataset.time).getTime()) / 1000;
        el.style.width = Math.min((worked / requiredSeconds) * 100, 100) + '%';
    });
}

setInterval(updateTimers, 1000);
updateTimers();

// ── Activity Feed ───────────────────────────────────
function loadActivityFeed(){
    fetch('/admin/activity-feed')
        .then(r => r.json())
        .then(data => {
            const feed = document.getElementById('activity-feed');
            if(data.length === 0){
                feed.innerHTML = `<div class="empty-state"><div class="empty-icon">📭</div><p>No recent activity</p></div>`;
                return;
            }
            feed.innerHTML = data.map(a => `
                <div class="activity-item">
                    <div class="text-sm leading-tight">
                        <span class="font-semibold text-gray-900">${a.name}</span><br>
                        <span class="text-xs text-gray-400">${a.action}</span>
                    </div>
                    <span class="text-xs font-mono text-gray-400">${a.time}</span>
                </div>
            `).join('');
        });
}

setInterval(loadActivityFeed, 10000);
loadActivityFeed();

</script>
</x-app-layout>
