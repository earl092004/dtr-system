<x-app-layout>

<x-slot name="header">
    <div class="flex justify-between items-center">
        <div>
            <p class="text-xs font-semibold tracking-[0.2em] uppercase text-indigo-400 mb-1">Employee Portal</p>
            <h1 class="text-2xl font-bold text-gray-900">
                Welcome back, {{ auth()->user()->name }} 👋
            </h1>
            <p class="text-sm text-gray-400 mt-1">📅 {{ now()->format('l, F d, Y') }}</p>
        </div>
    </div>
</x-slot>

<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap');
* { font-family: 'DM Sans', sans-serif; }
#workTimer { font-family: 'JetBrains Mono', monospace !important; }

.dash-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid #eeeeee;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04), 0 0 1px rgba(0,0,0,0.06);
}

.alert-success {
    display: flex; align-items: center; gap: 10px;
    padding: 14px 18px;
    background: #f0fdf4; border: 1px solid #bbf7d0;
    border-radius: 14px; color: #15803d;
    font-size: 0.9rem; font-weight: 500;
    margin-bottom: 1.5rem;
}
.alert-error {
    display: flex; align-items: center; gap: 10px;
    padding: 14px 18px;
    background: #fef2f2; border: 1px solid #fecaca;
    border-radius: 14px; color: #dc2626;
    font-size: 0.9rem; font-weight: 500;
    margin-bottom: 1.5rem;
}

.section-label {
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 8px;
}

.pulse-dot {
    width: 10px; height: 10px; border-radius: 50%;
    background: #22c55e;
    animation: pulse 1.8s infinite;
    display: inline-block;
    flex-shrink: 0;
}
@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.4; transform: scale(1.4); }
}

.status-pill-in {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 6px 16px;
    background: #dcfce7; color: #16a34a;
    border-radius: 99px; font-size: 0.85rem; font-weight: 700;
}
.status-pill-out {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 6px 16px;
    background: #f3f4f6; color: #6b7280;
    border-radius: 99px; font-size: 0.85rem; font-weight: 700;
}

.clock-btn {
    width: 100%;
    padding: 18px 24px;
    border-radius: 14px;
    font-size: 1.05rem;
    font-weight: 700;
    letter-spacing: 0.01em;
    border: none;
    cursor: pointer;
    transition: transform 0.15s, box-shadow 0.15s;
    display: flex; align-items: center; justify-content: center; gap: 10px;
}
.clock-btn-in {
    background: linear-gradient(135deg, #4f46e5, #6d28d9);
    color: #fff;
    box-shadow: 0 6px 20px rgba(79,70,229,0.35);
}
.clock-btn-in:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(79,70,229,0.45); }
.clock-btn-out {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff;
    box-shadow: 0 6px 20px rgba(239,68,68,0.32);
}
.clock-btn-out:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(239,68,68,0.42); }

.records-btn {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 17px 24px;
    border-radius: 14px;
    font-size: 1rem; font-weight: 600;
    border: 2px solid #e5e7eb;
    color: #374151; background: #fff;
    text-decoration: none;
    transition: border-color 0.15s, background 0.15s, transform 0.15s, color 0.15s;
}
.records-btn:hover {
    border-color: #a5b4fc; background: #eef2ff; color: #4f46e5;
    transform: translateY(-1px);
}

.modal-overlay {
    position: fixed; inset: 0;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(6px);
    display: flex; align-items: center; justify-content: center;
    z-index: 50; padding: 1rem;
    animation: fadeIn 0.15s ease;
}
@keyframes fadeIn { from { opacity: 0 } to { opacity: 1 } }
.modal-box {
    background: #fff; border-radius: 24px;
    max-width: 460px; width: 100%;
    box-shadow: 0 24px 60px rgba(0,0,0,0.18);
    animation: slideUp 0.2s ease; overflow: hidden;
}
@keyframes slideUp {
    from { transform: translateY(16px); opacity: 0 }
    to   { transform: translateY(0);    opacity: 1 }
}
.modal-btn-primary {
    flex: 1; padding: 13px; width: 100%;
    background: linear-gradient(135deg, #4f46e5, #6d28d9);
    color: #fff; border: none; border-radius: 12px;
    font-size: 0.9rem; font-weight: 700; cursor: pointer;
    transition: opacity 0.15s;
}
.modal-btn-primary:hover { opacity: 0.88; }
.modal-btn-secondary {
    flex: 1; padding: 13px;
    background: #f3f4f6; color: #374151;
    border: none; border-radius: 12px;
    font-size: 0.9rem; font-weight: 600; cursor: pointer;
    transition: background 0.15s;
}
.modal-btn-secondary:hover { background: #e5e7eb; }
</style>

<div class="py-10 bg-gray-50 min-h-screen">
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error">⚠️ {{ session('error') }}</div>
    @endif

    {{-- ── STATUS + TIMER ── --}}
    <div class="dash-card p-8 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            <div>
                <p class="section-label">Current Status</p>
                @if($attendance && $attendance->time_in && !$attendance->time_out)
                    <div class="mb-4">
                        <span class="status-pill-in">
                            <span class="pulse-dot"></span> Checked In
                        </span>
                    </div>
                    <p class="text-gray-500 text-sm">
                        Clocked in at
                        <span class="font-bold text-gray-800" style="font-family:'JetBrains Mono',monospace">
                            {{ $attendance->time_in }}
                        </span>
                    </p>
                    <p class="text-gray-400 text-xs mt-1">{{ now()->format('l, F d') }}</p>
                @else
                    <div class="mb-4">
                        <span class="status-pill-out">⬤ Not Clocked In</span>
                    </div>
                    <p class="text-gray-400 text-sm">Ready to start your shift</p>
                    <p class="text-gray-400 text-xs mt-1">{{ now()->format('l, F d') }}</p>
                @endif
            </div>

            <div class="md:border-l md:border-gray-100 md:pl-10">
                <p class="section-label">Time Worked Today</p>
                @if($attendance && $attendance->time_in && !$attendance->time_out)
                    <p id="workTimer"
                       style="font-family:'JetBrains Mono',monospace; font-size:3rem; font-weight:700; color:#111827; letter-spacing:-0.03em; line-height:1; margin: 6px 0">
                        00:00:00
                    </p>
                    <p class="text-gray-400 text-xs mt-3">Live — updates every second</p>
                    <script>
                    const _startTime = new Date("{{ $attendance->date }} {{ $attendance->time_in }}").getTime();
                    setInterval(function(){
                        const diff = Date.now() - _startTime;
                        const h = Math.floor(diff / 3600000);
                        const m = Math.floor((diff % 3600000) / 60000);
                        const s = Math.floor((diff % 60000) / 1000);
                        document.getElementById("workTimer").textContent =
                            String(h).padStart(2,'0') + ":" +
                            String(m).padStart(2,'0') + ":" +
                            String(s).padStart(2,'0');
                    }, 1000);
                    </script>
                @else
                    <p style="font-family:'JetBrains Mono',monospace; font-size:3rem; font-weight:700; color:#d1d5db; letter-spacing:-0.03em; line-height:1; margin: 6px 0">
                        --:--:--
                    </p>
                    <p class="text-gray-400 text-xs mt-3">Clock in to start tracking</p>
                @endif
            </div>

        </div>
    </div>

    {{-- ── ACTION CARDS ── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Clock In / Out --}}
        <div class="dash-card p-8">
            <p class="section-label">Time Tracking</p>

            @if($attendance && $attendance->time_in && !$attendance->time_out)
                <h3 class="text-xl font-bold text-gray-900 mb-1">End Your Session</h3>
                <p class="text-sm text-gray-400 mb-6">Click below when you're done for the day</p>
                @if(auth()->user()->role === 'employee')
                <form method="POST" action="{{ route('attendance') }}">
                    @csrf
                    <button type="submit" class="clock-btn clock-btn-out">
                        <span style="font-size:1.2rem">🔴</span> Clock Out
                    </button>
                </form>
                @endif
            @else
                <h3 class="text-xl font-bold text-gray-900 mb-1">Start Your Session</h3>
                <p class="text-sm text-gray-400 mb-6">Record your attendance for today</p>
                @if(auth()->user()->role === 'employee')
                <form method="POST" action="{{ route('attendance') }}">
                    @csrf
                    <button type="submit" class="clock-btn clock-btn-in">
                        <span style="font-size:1.2rem">🟢</span> Clock In
                    </button>
                </form>
                @endif
            @endif
        </div>

        {{-- Records --}}
        <div class="dash-card p-8">
            <p class="section-label">Records</p>
            <h3 class="text-xl font-bold text-gray-900 mb-1">Attendance History</h3>
            <p class="text-sm text-gray-400 mb-6">View your past logs and export reports</p>
            <a href="{{ route('records') }}" class="records-btn">
                📋 View Records
            </a>
        </div>

    </div>

</div>
</div>

{{-- ── WARNING MODAL ── --}}
@if(session('warning'))
<div id="warningModal" class="modal-overlay">
    <div class="modal-box">
        <div style="padding:28px 28px 20px; border-bottom:1px solid #f3f4f6; display:flex; align-items:center; gap:14px">
            <div style="width:48px;height:48px;border-radius:14px;background:#fff7ed;display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0">⚠️</div>
            <div>
                <h2 style="font-size:1rem;font-weight:800;color:#111827;margin:0">Attendance Already Completed</h2>
                <p style="font-size:0.8rem;color:#9ca3af;margin:3px 0 0">You've already fulfilled your required hours today</p>
            </div>
        </div>
        <div style="padding:24px 28px 28px">
            <p style="font-size:0.9rem;color:#4b5563;line-height:1.6;margin-bottom:22px">{{ session('warning') }}</p>
            <div style="display:flex;gap:10px">
                <form method="POST" action="{{ route('continue.work') }}" style="flex:1">
                    @csrf
                    <button type="submit" class="modal-btn-primary">Continue Working</button>
                </form>
                <button onclick="document.getElementById('warningModal').style.display='none'"
                        class="modal-btn-secondary" style="flex:1">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>
@endif

</x-app-layout>
