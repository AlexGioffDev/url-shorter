<!DOCTYPE html>
<html class="" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>URL SHORTER</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style type="text/tailwindcss">
            /* Class based dark mode */
            @variant dark (&:where(.dark, .dark *));
        </style>
    </head>
    <body class="bg-stone-200 dark:bg-stone-800 p-10 transition-all duration-300 ease-in">
        <header class="flex w-full p-5 justify-between items-center">
            <h1 class="text-6xl uppercase font-black text-stone-800 dark:text-stone-200">URL Shorter</h1>
            <button class="bg-red-100 border border-stone-900" id="theme">Change theme</button>
        </header>
        <main class="max-w-7xl w-full mx-auto py-5 ">
            {{ $slot }}
        </main>
    </body>
    <script src="/js/app.js"></script>
</html>
