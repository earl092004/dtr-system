<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">
        Welcome back, {{ auth()->user()->name }} 👋
    </h1>

    <p class="text-gray-500 mt-1">
        {{ now()->format('l, F d, Y') }}
    </p>
</div>
        </div>


    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Alert --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Alert --}}
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-100 border border-red-300 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

                @if(auth()->user()->role === 'employee')

    {{-- Time In / Time Out --}}
    <form method="POST" action="{{ route('attendance') }}">
        @csrf
        <x-primary-button>
            Time In / Time Out
        </x-primary-button>
    </form>

@endif


            <!-- Status & Hours Worked Card -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-8 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Status Section -->
                    <div class="border-r border-gray-200 pr-8 md:pr-8">
                        <p class="text-gray-600 text-sm uppercase tracking-wide mb-2">Current Status</p>
                        @if($attendance && $attendance->time_in && !$attendance->time_out)
                            <p class="text-3xl font-semibold text-green-600 mb-2">Checked In</p>
                            <p class="text-gray-500 text-sm">Time In: <span class="font-medium">{{ $attendance->time_in }}</span></p>
                        @else
                            <p class="text-3xl font-semibold text-gray-700 mb-2">Checked Out</p>
                            <p class="text-gray-500 text-sm">Ready to clock in</p>
                        @endif
                    </div>

                    <!-- Hours Worked Section (Show when checked in) -->
                    @if($attendance && $attendance->time_in && !$attendance->time_out)
                    <div class="pl-8 md:pl-8">
                        <p class="text-gray-600 text-sm uppercase tracking-wide mb-2">Hours Worked</p>
                        <p class="text-3xl font-semibold text-gray-900 font-mono" id="workTimer">00:00:00</p>
                        <p class="text-gray-500 text-sm mt-2">Since {{ $attendance->time_in }}</p>
                    </div>

                    <script>
                    let startTime = new Date("{{ $attendance->date }} {{ $attendance->time_in }}").getTime();

                    setInterval(function(){
                        let now = new Date().getTime();
                        let diff = now - startTime;

                        let hours = Math.floor(diff / (1000 * 60 * 60));
                        let minutes = Math.floor((diff % (1000*60*60)) / (1000*60));
                        let seconds = Math.floor((diff % (1000*60)) / 1000);

                        document.getElementById("workTimer").innerHTML =
                            String(hours).padStart(2,'0') + ":" +
                            String(minutes).padStart(2,'0') + ":" +
                            String(seconds).padStart(2,'0');
                    }, 1000);
                    </script>
                    @else
                    <div class="pl-8 md:pl-8">
                        <p class="text-gray-600 text-sm uppercase tracking-wide mb-2">Hours Worked</p>
                        <p class="text-3xl font-semibold text-gray-400 font-mono">--:--:--</p>
                        <p class="text-gray-500 text-sm mt-2">Clock in to start tracking</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Action Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Time In/Out Card -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow">
                    <div class="px-6 py-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Time Tracking</h3>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 text-sm mb-6">Record your attendance</p>
                        <form method="POST" action="{{ route('attendance') }}">
                            @csrf
                            <button type="submit" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-semibold py-3 rounded-lg transition-colors">
                                Time In / Time Out
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Records Card -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow">
                    <div class="px-6 py-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Attendance Records</h3>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 text-sm mb-6">View your history and export</p>
                        <a href="{{ route('records') }}" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-semibold py-3 rounded-lg transition-colors block text-center">
                            View Records
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- WARNING MODAL --}}
    @if(session('warning'))
    <div id="warningModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg shadow-lg max-w-md w-full">
            <div class="px-6 py-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Attendance Already Completed</h2>
            </div>

            <div class="p-6">
                <p class="text-gray-600 mb-6">{{ session('warning') }}</p>

                <div class="flex gap-3">
                    <form method="POST" action="{{ route('continue.work') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-semibold py-2 rounded-lg transition-colors">
                            Continue
                        </button>
                    </form>

                    <button onclick="document.getElementById('warningModal').style.display='none'" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-900 font-semibold py-2 rounded-lg transition-colors">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

</x-app-layout>
