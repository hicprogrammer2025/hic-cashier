<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/js/all.min.js" integrity="sha512-b+nQTCdtTBIRIbraqNEwsjB6UvL3UEMkXnhzd8awtCYh0Kcsjl9uEgwVFVbhoj3uu1DO1ZMacNvLoyJJiNfcvg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main>
                {{ $slot }}
            </main>
        </div>
        <script>
            /**
             *
             * @param {Function} fn - The function to debounce.
             * @param {number} wait - The delay in milliseconds after the last call before invoking the function.
             * @param {boolean} [immediate=false] - If true, the function is triggered at the beginning of the delay period instead of at the end.
             * @returns {Function} - Returns the debounced function.
            */
            const debounce = (fn, wait, immediate = false) => {
                let timer;
                return function (...args) {
                    const callNow = immediate && !timer;
                    clearTimeout(timer);
                    timer = setTimeout(() => {
                        timer = null;
                        if (!immediate) fn.apply(this, args);
                    }, wait);
                    if (callNow) fn.apply(this, args);
                };
            };

            const removeCommas = (value) => value.replace(/,/g, '');
        </script>
        @stack('scripts')
    </body>
</html>
