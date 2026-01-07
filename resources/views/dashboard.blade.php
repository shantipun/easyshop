<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- Personalized welcome -->
                    <h1 class="text-2xl font-bold mb-4">
                        Welcome, {{ auth()->user()->name }}!
                    </h1>

                    <p>
                        You're successfully logged in. This is your dashboard.
                    </p>

                    <!-- You can add links to other pages -->
                   

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
