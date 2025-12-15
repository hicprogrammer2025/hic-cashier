<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="w-full h-screen">
    <div class="relative flex items-center min-h-full w-full justify-center bg-slate-50">
        <div class="p-5 flex flex-col items-center justify-center h-[500px] w-[500px] bg-slate-400 rounded-xl">
            <img src="{{ asset('hiclogo.png') }}" alt="HIC Logo" width="100 mb-20">
            <h1 class="text-center uppercase font-bold text-3xl text-slate-100 mb-4">Holy Infant College of Tacloban
                City. INC.
            </h1>
            <p class="text-xl font-medium text-slate-50 mb-12">Cashier's Office</p>
            @if (Route::has('login'))
                @auth
                    <a
                        href="{{ url('/students') }}"
                        class="no-underline bg-slate-50 text-gray-800 px-4 py-2 rounded-lg uppercase font-medium hover:bg-slate-700 hover:text-white transition-all"
                    >
                        Go to Students
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="no-underline bg-slate-50 text-gray-800 px-4 py-2 rounded-lg uppercase font-medium hover:bg-slate-700 hover:text-white transition-all"
                    >
                        Log in
                    </a>
                @endauth
            @endif
        </div>
    </div>
</body>

</html>
