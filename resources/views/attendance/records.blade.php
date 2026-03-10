<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-900">Attendance Records</h2>
        <p class="text-gray-600 text-sm mt-1">View and manage your attendance history</p>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Export Button -->
            <div class="mb-6">
                <a href="{{ route('export.dtr') }}" class="inline-block bg-gray-900 hover:bg-gray-800 text-white font-semibold py-2 px-6 rounded-lg transition-colors">
                    Export to Excel
                </a>
            </div>

            <!-- Records Table -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    @if($records->count() > 0)
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200 bg-gray-50">
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Date</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Time In</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Time Out</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Duration</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($records as $record)
                                <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ \Carbon\Carbon::parse($record->date)->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $record->time_in ? \Carbon\Carbon::parse($record->time_in)->format('h:i A') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $record->time_out ? \Carbon\Carbon::parse($record->time_out)->format('h:i A') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        @if($record->time_in && $record->time_out)
                                            @php
                                                $timeIn = \Carbon\Carbon::parse($record->time_in);
                                                $timeOut = \Carbon\Carbon::parse($record->time_out);
                                                $hours = $timeIn->diffInHours($timeOut);
                                                $minutes = $timeIn->diffInMinutes($timeOut) % 60;
                                            @endphp
                                            {{ $hours }}h {{ $minutes }}m
                                        @else
                                            In Progress
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="px-6 py-12 text-center">
                            <p class="text-gray-500 text-sm mb-2">No attendance records found</p>
                            <p class="text-gray-400 text-xs">Your attendance will be recorded when you clock in</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
