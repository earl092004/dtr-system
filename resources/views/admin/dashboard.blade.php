<x-app-layout>

<x-slot name="header">
<div class="flex justify-between items-center">
<div>
<h1 class="text-3xl font-bold text-gray-900">
Welcome back, {{ auth()->user()->name }} 👋
</h1>

<p class="text-sm text-gray-500 mt-2">
📅 {{ now()->format('l, F d, Y') }}
</p>
</div>
</div>
</x-slot>

<div class="py-12 bg-gradient-to-br from-gray-50 to-white min-h-screen">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

{{-- SECTION: TODAY'S OVERVIEW --}}
<div class="mb-8">
<h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
<span class="w-1.5 h-8 bg-indigo-600 rounded-full mr-3"></span>
Today's Overview
</h2>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

<div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100">
<div class="flex items-center justify-between">
<div>
<p class="text-gray-600 text-sm font-medium">Total Employees</p>
<p class="text-4xl font-bold text-gray-900 mt-2">{{ $employees }}</p>
</div>
<div class="text-4xl">👥</div>
</div>
</div>

<div class="bg-gradient-to-br from-green-50 to-white p-6 rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 border border-green-100">
<div class="flex items-center justify-between">
<div>
<p class="text-green-700 text-sm font-medium">Present Today</p>
<p class="text-4xl font-bold text-green-600 mt-2">{{ $present ?? 0 }}</p>
</div>
<div class="text-4xl">✅</div>
</div>
</div>

<div class="bg-gradient-to-br from-orange-50 to-white p-6 rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 border border-orange-100">
<div class="flex items-center justify-between">
<div>
<p class="text-orange-700 text-sm font-medium">Late Today</p>
<p class="text-4xl font-bold text-orange-600 mt-2">{{ $late ?? 0 }}</p>
</div>
<div class="text-4xl">⏰</div>
</div>
</div>

<a href="/admin/pending-users" class="bg-gradient-to-br from-indigo-50 to-white p-6 rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 border border-indigo-100 group">
<div class="flex items-center justify-between">
<div>
<h3 class="font-semibold text-lg text-gray-900 group-hover:text-indigo-600 transition">Approve Users</h3>
<p class="text-sm text-gray-600 mt-2">{{ $pending }} awaiting approval</p>
</div>
<div class="text-4xl">⚙️</div>
</div>
</a>

</div>
</div>


{{-- SECTION: ADMIN ACTIONS --}}
<div class="mt-12">
<h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
<span class="w-1.5 h-8 bg-indigo-600 rounded-full mr-3"></span>
Admin Actions
</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

<a href="{{ route('admin.employees') }}" class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-lg hover:scale-105 transition-all duration-300 border border-gray-100 group">
<div class="flex items-center justify-between">
<div>
<h3 class="font-semibold text-lg text-gray-900 group-hover:text-indigo-600 transition">Manage Employees</h3>
<p class="text-sm text-gray-600 mt-2">View and manage employee accounts</p>
</div>
<div class="text-3xl group-hover:scale-125 transition-transform">👤</div>
</div>
</a>

<a href="/admin/reports" class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-lg hover:scale-105 transition-all duration-300 border border-gray-100 group">
<div class="flex items-center justify-between">
<div>
<h3 class="font-semibold text-lg text-gray-900 group-hover:text-indigo-600 transition">Reports</h3>
<p class="text-sm text-gray-600 mt-2">Generate attendance reports</p>
</div>
<div class="text-3xl group-hover:scale-125 transition-transform">📊</div>
</div>
</a>

</div>
</div>


{{-- ATTENDANCE OVERVIEW + LIVE ACTIVITY --}}
<div class="mt-12">

<h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
<span class="w-1.5 h-8 bg-indigo-600 rounded-full mr-3"></span>
Attendance Overview
</h2>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

<div class="lg:col-span-2 bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
<canvas id="attendanceChart" height="120"></canvas>
</div>

<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">

<h3 class="font-semibold text-lg text-gray-900 mb-4">
Live Attendance Activity
</h3>

<div id="activity-feed" class="space-y-4 max-h-80 overflow-y-auto">

@forelse($recentAttendance as $activity)

<div class="flex justify-between items-center border-b pb-2">

<div class="text-sm text-gray-700">
<strong>{{ $activity->user->name }}</strong>
{{ $activity->time_out ? 'clocked out' : 'clocked in' }}
</div>

<div class="text-xs text-gray-500">
{{ $activity->time_in ?? $activity->time_out }}
</div>

</div>

@empty

<p class="text-gray-500 text-sm">
No recent activity
</p>

@endforelse

</div>

</div>

</div>
</div>


<h3 class="text-lg font-semibold text-gray-700 mb-4 mt-12">
Attendance Leaderboard
</h3>

<div class="bg-white rounded-xl shadow-sm p-6">

<table class="w-full">

<thead class="border-b">
<tr>
<th class="py-2 text-left">Employee</th>
<th class="py-2 text-right">Attendance Rate</th>
</tr>
</thead>

<tbody>

@foreach($leaderboard as $index => $emp)

<tr class="border-b">

<td class="py-2">

@if($index == 0) 🥇
@elseif($index == 1) 🥈
@elseif($index == 2) 🥉
@endif

{{ $emp['name'] }}

</td>

<td class="py-2 text-right font-semibold">
{{ $emp['rate'] }}%
</td>

</tr>

@endforeach

</tbody>

</table>

</div>


{{-- CURRENTLY WORKING EMPLOYEES --}}
<div class="mt-12">
<h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
<span class="w-1.5 h-8 bg-emerald-600 rounded-full mr-3"></span>
Currently Working Employees
</h2>

<div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100 overflow-hidden">

<table class="w-full text-left">

<thead class="border-b border-gray-200 bg-gray-50">
<tr>
<th class="py-4 px-4 text-sm font-semibold text-gray-700">Employee</th>
<th class="py-4 px-4 text-sm font-semibold text-gray-700">Time In</th>
<th class="py-4 px-4 text-sm font-semibold text-gray-700">Worked Timer</th>
<th class="py-4 px-4 text-sm font-semibold text-gray-700">Remaining Timer</th>
<th class="py-4 px-4 text-sm font-semibold text-gray-700">Progress</th>
<th class="py-4 px-4 text-sm font-semibold text-gray-700">Status</th>
</tr>
</thead>

<tbody>

@forelse($currentWorkers as $work)

<tr class="border-b">
<td class="py-2">{{ $work->user->name }}</td>

<td class="py-2">
{{ $work->time_in }}
</td>

<td class="py-2 font-mono">
<span class="worked-timer"
data-time="{{ \Carbon\Carbon::parse($work->date.' '.$work->time_in)->toIso8601String() }}">
00:00:00
</span>
</td>

<td class="py-2 w-48">

<div class="w-full bg-gray-200 rounded-full h-3">

<div class="work-progress bg-green-500 h-3 rounded-full"
data-time="{{ \Carbon\Carbon::parse($work->date.' '.$work->time_in)->toIso8601String() }}"
style="width:0%">
</div>

</div>

</td>

<td class="py-2 font-mono">
<span class="remaining-timer"
data-time="{{ \Carbon\Carbon::parse($work->date.' '.$work->time_in)->toIso8601String() }}">
00:00:00
</span>
</td>

<td class="py-2 text-green-600 font-semibold">
Working
</td>

</tr>

@empty

<tr>
<td colspan="3" class="py-8 text-center text-gray-500">
<div class="text-gray-400 text-4xl mb-2">😴</div>
No employees currently clocked in.
</td>
</tr>

@endforelse

</tbody>

</table>
</div>
</div>

{{-- WORKFORCE STATUS --}}
<div class="mt-12">
<h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
<span class="w-1.5 h-8 bg-blue-600 rounded-full mr-3"></span>
Employee Workforce Status
</h2>


<div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100 overflow-hidden">
<table class="w-full text-left">

<thead class="border-b border-gray-200 bg-gray-50">
<tr>
<th class="py-4 px-4 text-sm font-semibold text-gray-700">Employee</th>
<th class="py-4 px-4 text-sm font-semibold text-gray-700">Time In</th>
<th class="py-4 px-4 text-sm font-semibold text-gray-700">Status</th>
</tr>
</thead>

<tbody>

@foreach($employeeStatus as $emp)

<tr class="border-b border-gray-100 hover:bg-gray-50 transition">

<td class="py-4 px-4 text-gray-900 font-medium">
{{ $emp['name'] }}
</td>

<td class="py-4 px-4 text-gray-600">
{{ $emp['time_in'] ?? '—' }}
</td>

<td class="py-4 px-4">

@if($emp['status'] == 'Working')
<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700">✓ Working</span>

@elseif($emp['status'] == 'Finished')
<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-700">✓ Finished</span>

@elseif($emp['status'] == 'Absent')
<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700">✗ Absent</span>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>
</div>
</div>

{{-- LATE EMPLOYEES TODAY --}}
<h3 class="text-lg font-semibold text-gray-700 mb-4 mt-12">
Late Employees Today
</h3>

<div class="bg-white rounded-xl shadow-sm p-6">

<table class="w-full text-left">

<thead class="border-b">
<tr>
<th class="py-2">Employee</th>
<th class="py-2">Time In</th>
<th class="py-2">Status</th>
</tr>
</thead>

<tbody>

@forelse($lateEmployees as $late)

<tr class="border-b">

<td class="py-2">
{{ $late->user->name }}
</td>

<td class="py-2">
{{ $late->time_in }}
</td>

<td class="py-2">
<span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-600 font-semibold">
Late
</span>
</td>

</tr>

@empty

<tr>
<td colspan="3" class="py-8 text-center text-gray-500">
No employees arrived late today.
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>
</div>



</x-app-layout>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('attendanceChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($weeklyLabels) !!},
        datasets: [{
            label: 'Employees Present',
            data: {!! json_encode($weeklyPresent) !!},
            backgroundColor: '#4f46e5',
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});


const requiredHours = {{ config('attendance.required_hours') }};
const requiredSeconds = requiredHours * 3600;

function updateTimers(){

    document.querySelectorAll('.worked-timer').forEach(function(el){

        const startTime = new Date(el.dataset.time).getTime();
        const now = new Date().getTime();

        let diff = Math.floor((now - startTime) / 1000);

        let hours = Math.floor(diff / 3600);
        let minutes = Math.floor((diff % 3600) / 60);
        let seconds = diff % 60;

        el.innerHTML =
            String(hours).padStart(2,'0') + ":" +
            String(minutes).padStart(2,'0') + ":" +
            String(seconds).padStart(2,'0');

    });

    document.querySelectorAll('.remaining-timer').forEach(function(el){

        const startTime = new Date(el.dataset.time).getTime();
        const now = new Date().getTime();

        let worked = Math.floor((now - startTime) / 1000);
        let remaining = requiredSeconds - worked;

        if(remaining < 0){
            remaining = 0;
        }

        let hours = Math.floor(remaining / 3600);
        let minutes = Math.floor((remaining % 3600) / 60);
        let seconds = remaining % 60;

        el.innerHTML =
            String(hours).padStart(2,'0') + ":" +
            String(minutes).padStart(2,'0') + ":" +
            String(seconds).padStart(2,'0');

    });

    document.querySelectorAll('.work-progress').forEach(function(el){

    const startTime = new Date(el.dataset.time).getTime();
    const now = new Date().getTime();

    let worked = (now - startTime) / 1000;

    let percent = (worked / requiredSeconds) * 100;

    if(percent > 100){
        percent = 100;
    }

    el.style.width = percent + "%";

});

}

setInterval(updateTimers,1000);
updateTimers();

function loadActivityFeed(){

fetch('/admin/activity-feed')
.then(response => response.json())
.then(data => {

let html = '';

if(data.length === 0){
html = `<p class="text-gray-500 text-sm">No recent activity</p>`;
}else{

data.forEach(a => {

html += `
<div class="flex justify-between items-center border-b pb-2">

<div class="text-sm text-gray-700">
<strong>${a.name}</strong> ${a.action}
</div>

<div class="text-xs text-gray-500">
${a.time}
</div>

</div>
`;

});

}

document.getElementById('activity-feed').innerHTML = html;

});

}

setInterval(loadActivityFeed, 10000);
loadActivityFeed();

</script>
