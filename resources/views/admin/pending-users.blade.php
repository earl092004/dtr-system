<x-app-layout>

<x-slot name="header">
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
Pending User Approvals
</h2>
</x-slot>

<div class="py-12">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

@if(session('success'))
<div class="text-green-600 mb-4">
{{ session('success') }}
</div>
@endif

<table class="min-w-full bg-white border">

<thead>
<tr>
<th class="border px-4 py-2">Name</th>
<th class="border px-4 py-2">Email</th>
<th class="border px-4 py-2">Action</th>
</tr>
</thead>

<tbody>

@foreach($users as $user)

<tr>
<td class="border px-4 py-2">{{ $user->name }}</td>
<td class="border px-4 py-2">{{ $user->email }}</td>

<td class="border px-4 py-2">

<form method="POST" action="{{ route('admin.approve', $user->id) }}">
    @csrf
    <button class="bg-green-600 text-white px-3 py-1 rounded">
        Approve
    </button>
</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>
</div>

</x-app-layout>
