<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: localStorage.getItem('theme') === 'dark' }"
      x-init="$watch('darkMode', val => localStorage.setItem('theme', val ? 'dark' : 'light'))"
      :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <!-- Fonts -->
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-[#FDFBF7] dark:bg-slate-900 text-gray-900 dark:text-gray-100 transition-colors duration-300">
        
        <!-- Navbar -->
        <div class="relative flex items-center justify-between px-6 py-6 max-w-7xl mx-auto">
            <div class="flex items-center space-x-2">
                <!-- Share/Connection Icon -->
                <svg class="w-8 h-8 text-blue-700 dark:text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                </svg>
                <span class="font-bold text-xl tracking-tight text-blue-900 dark:text-white">ShareBoard</span>
            </div>
            
            <div class="flex items-center space-x-4">
                <!-- Toggle -->
                <button @click="darkMode = !darkMode" class="p-2 rounded-full text-gray-500 hover:bg-gray-200 dark:hover:bg-slate-800 transition">
                    <svg x-show="darkMode" class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <svg x-show="!darkMode" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                </button>

                @if (Route::has('login'))
                    <nav class="flex space-x-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-blue-700 dark:text-gray-400 dark:hover:text-white">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-blue-700 dark:text-gray-400 dark:hover:text-white">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-full font-bold transition shadow-lg dark:bg-blue-600">Register</a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </div>
        </div>

        <!-- Hero Section -->
        <div class="relative max-w-7xl mx-auto px-6 pt-16 pb-24 sm:pb-32 lg:flex lg:pt-32">
            <div class="mx-auto max-w-2xl lg:mx-0 lg:max-w-xl lg:flex-shrink-0 lg:pt-8">
                <div class="mt-24 sm:mt-32 lg:mt-16">
                    <span class="rounded-full bg-blue-100 dark:bg-blue-900/30 px-3 py-1 text-sm font-semibold leading-6 text-blue-700 dark:text-blue-300 ring-1 ring-inset ring-blue-700/10">Now in Beta</span>
                </div>
                <h1 class="mt-10 text-4xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-6xl">
                    Connect and share your thoughts.
                </h1>
                <p class="mt-6 text-lg leading-8 text-gray-600 dark:text-gray-300">
                    Join the conversation. A simple, elegant platform designed for clarity and connection. Share what matters to you today.
                </p>
                <div class="mt-10 flex items-center gap-x-6">
                    @auth
                        <a href="{{ route('tweets.index') }}" class="rounded-full bg-blue-700 px-8 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition">Go to Feed</a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-full bg-blue-700 px-8 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition">Get Started</a>
                        <a href="{{ route('login') }}" class="text-sm font-semibold leading-6 text-gray-900 dark:text-white hover:text-blue-700 transition">Log in <span aria-hidden="true">→</span></a>
                    @endauth
                </div>
            </div>
            
            <!-- Illustration / Graphics -->
            <div class="mx-auto mt-16 flex max-w-2xl sm:mt-24 lg:ml-10 lg:mt-0 lg:mr-0 lg:max-w-none lg:flex-none xl:ml-32">
                <div class="max-w-3xl flex-none sm:max-w-5xl lg:max-w-none">
                    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-gray-100 dark:border-slate-700 w-80 rotate-3 transform hover:rotate-0 transition duration-500">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-bold">A</div>
                            <div>
                                <div class="font-bold text-gray-900 dark:text-white">Alice User</div>
                                <div class="text-xs text-gray-500">2 hours ago</div>
                            </div>
                        </div>
                        <div class="text-gray-700 dark:text-gray-300">
                            Loving the new minimalist design of this app! The Cream and Royal Blue theme is just perfect. 🎨 #Design #WebDev
                        </div>
                    </div>

                    <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-gray-100 dark:border-slate-700 w-80 -rotate-3 mt-6 ml-12 transform hover:rotate-0 transition duration-500">
                         <div class="flex items-center space-x-3 mb-4">
                            <div class="h-10 w-10 bg-green-100 rounded-full flex items-center justify-center text-green-700 font-bold">B</div>
                            <div>
                                <div class="font-bold text-gray-900 dark:text-white">Bob Dev</div>
                                <div class="text-xs text-gray-500">5 mins ago</div>
                            </div>
                        </div>
                        <div class="text-gray-700 dark:text-gray-300">
                            Dark mode support is finally here! My eyes are so happy right now. 🌙 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>