<div class="w-full max-w-sm">
    <div class="mb-6 text-center">
        <span class="mx-auto flex size-12 items-center justify-center rounded-xl bg-indigo-600 text-white">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5 12 3l8.25 4.5M3.75 7.5v9L12 21m-8.25-13.5L12 12m0 9 8.25-4.5v-9M12 21v-9m8.25-4.5L12 12" />
            </svg>
        </span>
        <h1 class="mt-4 text-xl font-semibold">Office Equipment Catalog</h1>
        <p class="mt-1 text-sm text-slate-500">Masuk untuk melihat katalog peralatan kantor.</p>
    </div>

    <form wire:submit="login" class="space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm" novalidate>
        <x-input label="Email" id="email" type="email" wire:model="email" error="email" autocomplete="username" autofocus />
        <x-input label="Password" id="password" type="password" wire:model="password" error="password" autocomplete="current-password" />

        <x-button type="submit" class="w-full" wire:loading.attr="disabled" wire:target="login">
            <span wire:loading.remove wire:target="login">Masuk</span>
            <span wire:loading wire:target="login">Memproses…</span>
        </x-button>
    </form>
</div>
