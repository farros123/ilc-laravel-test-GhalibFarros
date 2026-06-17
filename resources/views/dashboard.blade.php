<x-app-layout>

    <x-slot name="header">
        <h2
            class="font-bold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-violet-600 leading-tight outfit-font tracking-tight">
            Dashboard Overview
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Welcome Section -->
            <div class="mb-10 px-4 sm:px-0">
                <h3
                    class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-slate-800 to-indigo-800 outfit-font tracking-tight">
                    Welcome back, {{ Auth::user()->name }}! 🚀
                </h3>
                <p class="mt-2 text-base text-slate-500 font-medium">
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- Total Users Card -->
                <div class="rounded-2xl p-6 card-hover relative overflow-hidden group">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500 ease-out">
                    </div>
                    <div class="relative flex items-center z-10">
                        <div class="flex-shrink-0">
                            <div
                                class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5">
                            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Total Users</p>
                            <p class="text-4xl font-extrabold text-slate-800 outfit-font mt-1">{{ $totalUsers }}</p>
                        </div>
                    </div>
                </div>

                <!-- Total Categories Card -->
                <div class="rounded-2xl p-6 card-hover relative overflow-hidden group">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-gradient-to-br from-emerald-100 to-teal-100 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500 ease-out">
                    </div>
                    <div class="relative flex items-center z-10">
                        <div class="flex-shrink-0">
                            <div
                                class="w-14 h-14 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-200">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5">
                            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Categories</p>
                            <p class="text-4xl font-extrabold text-slate-800 outfit-font mt-1">{{ $totalCategories }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Total Items Card -->
                <div class="rounded-2xl p-6 card-hover relative overflow-hidden group">
                    <div
                        class="absolute -right-6 -top-6 w-24 h-24 bg-gradient-to-br from-amber-100 to-orange-100 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500 ease-out">
                    </div>
                    <div class="relative flex items-center z-10">
                        <div class="flex-shrink-0">
                            <div
                                class="w-14 h-14 bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-200">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5">
                            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Total Items</p>
                            <p class="text-4xl font-extrabold text-slate-800 outfit-font mt-1">{{ $totalItems }}</p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-12 text-center text-sm font-medium text-slate-400">
            </div>

        </div>
    </div>

</x-app-layout>