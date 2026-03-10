<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Doña Alejandra - Employee Attendance System</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                background: linear-gradient(135deg, #f3f4f6 0%, #ffffff 100%);
            }
            .input-field {
                border: 1px solid #e5e7eb;
                transition: all 0.3s ease;
            }
            .input-field:focus {
                border-color: #374151;
                box-shadow: 0 0 0 3px rgba(55, 65, 81, 0.1);
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased min-h-screen flex flex-col justify-center items-center px-4 py-6">
        <div class="w-full max-w-md">
            <!-- Logo Section -->
            <div class="text-center mb-8">
                <img src="https://dai-solutions.ph/wp-content/uploads/2024/07/logo-final-finale.png" alt="Doña Alejandra Inc." class="h-16 mx-auto mb-4 object-contain">
                {{-- <h1 class="text-2xl font-bold text-gray-900 mb-1">Doña Alejandra, Inc.</h1>
                <p class="text-gray-600 text-sm">Employee Attendance System</p> --}}
            </div>

            <!-- Form Card -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-8">
                    {{ $slot }}
                </div>
            </div>

            <!-- Footer -->
            <p class="text-center text-gray-600 text-xs mt-6">© 2026 Doña Alejandra, Inc. All rights reserved.</p>
        </div>
    </body>
</html>
