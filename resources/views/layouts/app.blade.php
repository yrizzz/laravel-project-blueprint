<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <div x-data="{ sidebarOpen: false }" x-on:keydown.escape.window="sidebarOpen = false" class="min-h-screen">
        {{-- Mobile overlay --}}
        <div
            x-cloak
            x-show="sidebarOpen"
            x-transition.opacity
            x-on:click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Sidebar --}}
        <aside
            id="sidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:translate-x-0"
            x-bind:class="sidebarOpen && 'translate-x-0'"
        >
            <div class="flex h-16 items-center gap-3 border-b border-slate-200 px-5">
                <span class="flex size-9 items-center justify-center rounded-lg bg-indigo-600 text-white">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5 12 3l8.25 4.5M3.75 7.5v9L12 21m-8.25-13.5L12 12m0 9 8.25-4.5v-9M12 21v-9m8.25-4.5L12 12" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold">Office Equipment</p>
                    <p class="text-xs text-slate-500">Catalog</p>
                </div>
            </div>

            <nav class="flex-1 space-y-1 p-3" aria-label="Navigasi utama">
                <a
                    href="{{ route('equipments.index') }}"
                    @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('equipments.*'),
                        'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! request()->routeIs('equipments.*'),
                    ])
                    @if (request()->routeIs('equipments.*')) aria-current="page" @endif
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 5.25h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5" />
                    </svg>
                    Katalog Peralatan
                </a>
            </nav>

            <div class="border-t border-slate-200 p-3">
                <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <x-button type="submit" variant="secondary" class="w-full">Keluar</x-button>
                </form>
            </div>
        </aside>

        <div class="lg:pl-64">
            {{-- Topbar --}}
            <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6">
                <button
                    type="button"
                    class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 lg:hidden"
                    x-on:click="sidebarOpen = true"
                    aria-controls="sidebar"
                    x-bind:aria-expanded="sidebarOpen"
                >
                    <span class="sr-only">Buka navigasi</span>
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <p class="min-w-0 flex-1 truncate text-base font-semibold">{{ $title ?? config('app.name') }}</p>

                <div class="flex items-center gap-3">
                    <span class="hidden text-sm text-slate-600 sm:inline">{{ auth()->user()->name }}</span>
                    <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium capitalize text-indigo-700">
                        {{ auth()->user()->getRoleNames()->first() ?? '-' }}
                    </span>
                </div>
            </header>

            <main class="mx-auto w-full max-w-6xl px-4 py-6 sm:px-6 lg:py-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    <x-toast />
</body>
</html>
