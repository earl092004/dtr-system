<x-app-layout>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<x-slot name="header">
<div class="flex justify-between items-center">
<h1 class="text-3xl font-bold text-gray-900">
<i class="fas fa-users text-indigo-600 mr-3"></i>Manage Employees
</h1>
<div class="text-sm text-gray-500 bg-indigo-50 px-4 py-2 rounded-lg">
<i class="fas fa-user-check text-indigo-600 mr-2"></i>Total: {{ count($employees) }} employees
</div>
</div>
</x-slot>

<div class="py-12 bg-gradient-to-br from-gray-50 to-white min-h-screen">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

<div class="mb-8">
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
<div>
<h2 class="text-2xl font-bold text-gray-900 flex items-center">
<span class="w-1.5 h-8 bg-indigo-600 rounded-full mr-3"></span>
Employee Directory
</h2>
<p class="text-gray-600 mt-2">View and manage all employees in the system</p>
</div>
<div class="flex gap-3">
<input type="text" placeholder="Search employees..." class="px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
<button class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition flex items-center gap-2">
<i class="fas fa-search"></i>Search
</button>
</div>
</div>
</div>

<div class="overflow-x-auto">
<table class="w-full text-left">

<thead class="bg-gradient-to-r from-indigo-50 to-blue-50 border-b border-gray-200">
<tr>
<th class="py-4 px-4 text-sm font-bold text-gray-700"><i class="fas fa-user text-indigo-600 mr-2"></i>Name</th>
<th class="py-4 px-4 text-sm font-bold text-gray-700"><i class="fas fa-shield-alt text-indigo-600 mr-2"></i>Role</th>
<th class="py-4 px-4 text-sm font-bold text-gray-700"><i class="fas fa-envelope text-indigo-600 mr-2"></i>Email</th>
<th class="py-4 px-4 text-sm font-bold text-gray-700 text-center"><i class="fas fa-cogs text-indigo-600 mr-2"></i>Actions</th>
</tr>
</thead>

<tbody>

@forelse($employees as $employee)

<tr class="border-b border-gray-100 hover:bg-indigo-50 transition">

<td class="py-4 px-4">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-400 to-blue-500 flex items-center justify-center text-white font-bold text-sm">
{{ substr($employee->name, 0, 1) }}
</div>
<div>
<p class="font-semibold text-gray-900">{{ $employee->name }}</p>
<p class="text-xs text-gray-500">ID: {{ $employee->id }}</p>
</div>
</div>
</td>

<td class="py-4 px-4">
<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
@if($employee->role === 'admin')
bg-purple-100 text-purple-700
@elseif($employee->role === 'manager')
bg-blue-100 text-blue-700
@else
bg-green-100 text-green-700
@endif
">
<i class="fas fa-check-circle mr-1"></i>{{ ucfirst($employee->role) }}
</span>
</td>

<td class="py-4 px-4">
<a href="mailto:{{ $employee->email }}" class="text-indigo-600 hover:text-indigo-900 flex items-center gap-2">
<i class="fas fa-envelope text-sm"></i>{{ $employee->email }}
</a>
</td>



<td class="py-4 px-4">
<div class="flex justify-center gap-2">
<a href="/admin/employees/{{ $employee->id }}" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-semibold">
<i class="fas fa-eye mr-1"></i>View Profile
</a>
</div>
</td>

</tr>

@empty
<tr>
<td colspan="4" class="py-12 text-center">
<div class="text-gray-400 text-5xl mb-4">
<i class="fas fa-inbox"></i>
</div>
<p class="text-gray-600 font-semibold">No employees found</p>
<p class="text-gray-500 text-sm mt-1">Start by adding new employees to the system</p>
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
