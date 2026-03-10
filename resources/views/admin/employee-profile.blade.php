<x-app-layout>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<x-slot name="header">
<h1 class="text-3xl font-bold text-gray-900"><i class="fas fa-id-card text-indigo-600 mr-3"></i>Employee Profile</h1>
</x-slot>

<div class="py-12 bg-gradient-to-br from-gray-50 to-white min-h-screen">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

<div class="bg-gradient-to-br from-indigo-50 to-white rounded-2xl shadow-sm border border-indigo-200 p-8 mb-8">

<div class="flex items-center justify-between">
<div>
<h2 class="text-3xl font-bold text-gray-900 mb-2">{{ $user->name }}</h2>
<p class="text-indigo-600 flex items-center gap-2"><i class="fas fa-envelope text-lg"></i>{{ $user->email }}</p>
<p class="text-gray-600 capitalize mt-3 flex items-center gap-2"><i class="fas fa-shield-alt text-lg text-indigo-600"></i><span class="font-semibold bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm">{{ ucfirst($user->role) }}</span></p>
</div>
<div class="text-6xl text-indigo-600"><i class="fas fa-user-tie"></i></div>
</div>

</div>





{{-- Attendance Overview --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-8">

<h2 class="text-2xl font-bold text-gray-900 mb-8 flex items-center">
<span class="w-1.5 h-8 bg-indigo-600 rounded-full mr-3"></span>
<i class="fas fa-chart-pie text-indigo-600 mr-2"></i>Attendance Analytics & Summary
</h2>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

{{-- Left Side : Chart --}}
<div class="flex flex-col items-center justify-center">
<h3 class="font-semibold text-base text-gray-700 mb-4">Attendance Distribution</h3>
<div class="flex justify-center w-full">
<canvas id="attendanceChart" style="max-width:420px; max-height:300px;"></canvas></div>

</div>


{{-- Right Side : Summary --}}
<div>

<div class="space-y-4">

<div class="space-y-4">
<h3 class="font-semibold text-gray-900 text-lg mb-4">Quick Summary</h3>

<div class="flex items-center justify-between bg-gradient-to-br from-green-50 to-white p-5 rounded-xl border border-green-200 hover:shadow-md transition-all">
<div>
<p class="text-sm text-green-700 font-medium"><i class="fas fa-check-circle text-green-600 mr-2"></i>Present Days</p>
</div>
<span class="text-3xl font-bold text-green-600">{{ $present }}</span>
</div>

<div class="flex items-center justify-between bg-gradient-to-br from-orange-50 to-white p-5 rounded-xl border border-orange-200 hover:shadow-md transition-all">
<div>
<p class="text-sm text-orange-700 font-medium"><i class="fas fa-clock text-orange-600 mr-2"></i>Late Days</p>
</div>
<span class="text-3xl font-bold text-orange-600">{{ $late }}</span>
</div>

<div class="flex items-center justify-between bg-gradient-to-br from-red-50 to-white p-5 rounded-xl border border-red-200 hover:shadow-md transition-all">
<div>
<p class="text-sm text-red-700 font-medium"><i class="fas fa-times-circle text-red-600 mr-2"></i>Absent Days</p>
</div>
<span class="text-3xl font-bold text-red-600">{{ $absent }}</span>
</div>

@php
$total = $present + $late + $absent;
$attendanceRate = $total > 0 ? round(($present / $total) * 100) : 0;
$lateRate = $total > 0 ? round(($late / $total) * 100) : 0;
$absenceRate = $total > 0 ? round(($absent / $total) * 100) : 0;
@endphp

<div class="border-t border-gray-200 pt-6 mt-6 space-y-4">
<h3 class="font-semibold text-gray-900 mb-4">Performance Metrics</h3>

<div class="space-y-3">
<div class="flex items-center justify-between">
<span class="text-gray-700 font-medium">Attendance Rate</span>
<div class="flex items-center gap-2">
<div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
<div class="h-full bg-green-500 rounded-full" style="width: {{ $attendanceRate }}%"></div>
</div>
<span class="font-bold text-green-600 text-lg w-12 text-right">{{ $attendanceRate }}%</span>
</div>
</div>

<div class="flex items-center justify-between">
<span class="text-gray-700 font-medium">Late Rate</span>
<div class="flex items-center gap-2">
<div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
<div class="h-full bg-orange-500 rounded-full" style="width: {{ $lateRate }}%"></div>
</div>
<span class="font-bold text-orange-600 text-lg w-12 text-right">{{ $lateRate }}%</span>
</div>
</div>

<div class="flex items-center justify-between">
<span class="text-gray-700 font-medium">Absence Rate</span>
<div class="flex items-center gap-2">
<div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
<div class="h-full bg-red-500 rounded-full" style="width: {{ $absenceRate }}%"></div>
</div>
<span class="font-bold text-red-600 text-lg w-12 text-right">{{ $absenceRate }}%</span>
</div>
</div>
</div>

</div>

</div>

</div>

</div>

</div>

</div>



{{-- Attendance Table --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

<h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
<span class="w-1.5 h-8 bg-emerald-600 rounded-full mr-3"></span>
<i class="fas fa-calendar-alt text-emerald-600 mr-2"></i>Monthly Attendance Records
</h2>

<div class="overflow-x-auto">
<table class="w-full text-left">

<thead class="bg-gray-50 border-b border-gray-200">
<tr>
<th class="py-4 px-4 text-sm font-semibold text-gray-700">Date</th>
<th class="py-4 px-4 text-sm font-semibold text-gray-700">Time In</th>
<th class="py-4 px-4 text-sm font-semibold text-gray-700">Time Out</th>
<th class="py-4 px-4 text-sm font-semibold text-gray-700">Status</th>
</tr>
</thead>

<tbody>

@forelse($records as $r)

<tr class="border-b border-gray-100 hover:bg-gray-50 transition">

<td class="py-4 px-4 text-gray-900 font-medium">{{ $r->date }}</td>
<td class="py-4 px-4 text-gray-600">{{ $r->time_in ?? '—' }}</td>
<td class="py-4 px-4 text-gray-600">{{ $r->time_out ?? '—' }}</td>

<td class="py-4 px-4">

@if($r->time_in)

@if($r->time_in > config('attendance.late_after'))
<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-orange-100 text-orange-700"><i class="fas fa-exclamation-circle mr-1"></i>Late</span>
@else
<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700"><i class="fas fa-check-circle mr-1"></i>Present</span>
@endif

@else
<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700"><i class="fas fa-times-circle mr-1"></i>Absent</span>
@endif

</td>

</tr>

@empty
<tr>
<td colspan="4" class="py-8 text-center text-gray-500">
<div class="text-gray-400 text-4xl mb-2"><i class="fas fa-inbox"></i></div>
No attendance records available.
</td>
</tr>
@endforelse

</tbody>

</table>
</div>

</div>

</div>

</div>
</div>

</x-app-layout>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('attendanceChart');

if (ctx) {
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Present', 'Late', 'Absent'],
            datasets: [{
                data: [
                    {{ $present }},
                    {{ $late }},
                    {{ $absent }}
                ],
                backgroundColor: [
                    '#16a34a',
                    '#f97316',
                    '#dc2626'
                ],
                borderColor: '#ffffff',
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: {
                            size: 14,
                            weight: 'bold'
                        },
                        padding: 15,
                        usePointStyle: true
                    }
                }
            }
        }
    });
}

</script>
