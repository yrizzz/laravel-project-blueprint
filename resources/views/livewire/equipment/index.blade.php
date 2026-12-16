@php
    $canManage = auth()->user()->can('equipment.update') || auth()->user()->can('equipment.delete');
@endphp

<div
    x-data="{
        state: 'loading',
        items: [],
        deleting: null,
        busy: false,
        async load() {
            this.state = 'loading';
            try {
                const response = await fetch(@js(route('api.equipments.index')), {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });
                if (response.status === 401) {
                    window.location.assign(@js(route('login')));
                    return;
                }
                const body = await response.json();
                if (! response.ok || ! body.success) {
                    throw new Error(body.message);
                }
                this.items = body.data;
                this.state = this.items.length ? 'success' : 'empty';
            } catch (error) {
                this.state = 'error';
            }
        },
        async destroy() {
            this.busy = true;
            try {
                await this.$wire.delete(this.deleting.id);
            } finally {
                this.busy = false;
                this.deleting = null;
            }
        },
    }"
    x-init="load()"
    x-on:equipment-deleted.window="load()"
>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Katalog Peralatan</h1>
            <p class="mt-1 text-sm text-slate-500">Daftar seluruh peralatan kantor yang terdaftar.</p>
        </div>
        @can('equipment.create')
            <x-button :href="route('equipments.create')">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Peralatan
            </x-button>
        @endcan
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        {{-- Loading --}}
        <div x-show="state === 'loading'" class="divide-y divide-slate-200" aria-busy="true">
            <span class="sr-only">Memuat data peralatan…</span>
            @for ($i = 0; $i < 5; $i++)
                <div class="flex animate-pulse items-center gap-4 px-4 py-4 sm:px-6">
                    <div class="h-4 w-20 rounded bg-slate-200"></div>
                    <div class="h-4 flex-1 rounded bg-slate-200"></div>
                    <div class="hidden h-4 w-28 rounded bg-slate-200 sm:block"></div>
                    <div class="h-5 w-16 rounded-full bg-slate-200"></div>
                </div>
            @endfor
        </div>

        {{-- Error --}}
        <div x-cloak x-show="state === 'error'" class="px-6 py-12 text-center" role="alert">
            <span class="mx-auto flex size-12 items-center justify-center rounded-full bg-rose-50 text-rose-600">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008M10.34 3.94 1.82 18a1.875 1.875 0 0 0 1.66 2.81h17.04A1.875 1.875 0 0 0 22.18 18L13.66 3.94a1.875 1.875 0 0 0-3.32 0Z" />
                </svg>
            </span>
            <h2 class="mt-4 text-base font-semibold">Gagal memuat data</h2>
            <p class="mt-1 text-sm text-slate-500">Terjadi kesalahan saat mengambil data peralatan.</p>
            <x-button variant="secondary" class="mt-5" x-on:click="load()">Coba lagi</x-button>
        </div>

        {{-- Empty --}}
        <div x-cloak x-show="state === 'empty'" class="px-6 py-12 text-center">
            <span class="mx-auto flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5 12 3 3.75 7.5m16.5 0v9L12 21m8.25-13.5L12 12m0 9-8.25-4.5v-9M12 21v-9M3.75 7.5 12 12" />
                </svg>
            </span>
            <h2 class="mt-4 text-base font-semibold">Belum ada peralatan</h2>
            <p class="mt-1 text-sm text-slate-500">Data peralatan akan tampil di sini setelah ditambahkan.</p>
            @can('equipment.create')
                <x-button class="mt-5" :href="route('equipments.create')">Tambah Peralatan</x-button>
            @endcan
        </div>

        {{-- Success: table on larger screens --}}
        <div x-cloak x-show="state === 'success'" class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th scope="col" class="px-6 py-3">Kode</th>
                        <th scope="col" class="px-6 py-3">Nama</th>
                        <th scope="col" class="px-6 py-3">Kategori</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        @if ($canManage)
                            <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <template x-for="item in items" x-bind:key="item.id">
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4 font-medium" x-text="item.code"></td>
                            <td class="px-6 py-4" x-text="item.name"></td>
                            <td class="px-6 py-4 text-slate-500" x-text="item.category"></td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                                    x-bind:class="item.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'"
                                    x-text="item.status === 'active' ? 'Aktif' : 'Nonaktif'"
                                ></span>
                            </td>
                            @if ($canManage)
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    @can('equipment.update')
                                        <a
                                            x-bind:href="@js(url('equipments')) + '/' + item.id + '/edit'"
                                            x-bind:aria-label="'Edit ' + item.code"
                                            class="rounded-md px-2 py-1 font-medium text-indigo-600 hover:bg-indigo-50"
                                        >Edit</a>
                                    @endcan
                                    @can('equipment.delete')
                                        <button
                                            type="button"
                                            x-on:click="deleting = item"
                                            x-bind:aria-label="'Hapus ' + item.code"
                                            class="rounded-md px-2 py-1 font-medium text-rose-600 hover:bg-rose-50"
                                        >Hapus</button>
                                    @endcan
                                </td>
                            @endif
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        {{-- Success: stacked cards on small screens --}}
        <ul x-cloak x-show="state === 'success'" class="divide-y divide-slate-200 md:hidden">
            <template x-for="item in items" x-bind:key="item.id">
                <li class="px-4 py-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500" x-text="item.code"></p>
                            <p class="mt-0.5 font-medium break-words" x-text="item.name"></p>
                            <p class="mt-0.5 text-sm text-slate-500" x-text="item.category"></p>
                        </div>
                        <span
                            class="inline-flex shrink-0 rounded-full px-2.5 py-1 text-xs font-medium"
                            x-bind:class="item.status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'"
                            x-text="item.status === 'active' ? 'Aktif' : 'Nonaktif'"
                        ></span>
                    </div>
                    @if ($canManage)
                        <div class="mt-3 flex gap-2">
                            @can('equipment.update')
                                <a
                                    x-bind:href="@js(url('equipments')) + '/' + item.id + '/edit'"
                                    x-bind:aria-label="'Edit ' + item.code"
                                    class="flex-1 rounded-lg border border-slate-200 px-3 py-2 text-center text-sm font-medium text-indigo-600 hover:bg-indigo-50"
                                >Edit</a>
                            @endcan
                            @can('equipment.delete')
                                <button
                                    type="button"
                                    x-on:click="deleting = item"
                                    x-bind:aria-label="'Hapus ' + item.code"
                                    class="flex-1 rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50"
                                >Hapus</button>
                            @endcan
                        </div>
                    @endif
                </li>
            </template>
        </ul>
    </div>

    @can('equipment.delete')
        {{-- Delete confirmation modal --}}
        <div
            x-cloak
            x-show="deleting"
            x-on:keydown.escape.window="busy || (deleting = null)"
            class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center"
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-title"
        >
            <div class="absolute inset-0 bg-slate-900/50" x-on:click="busy || (deleting = null)" aria-hidden="true"></div>
            <div x-show="deleting" x-transition class="relative w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                <h2 id="delete-title" class="text-lg font-semibold">Hapus peralatan?</h2>
                <p class="mt-2 text-sm text-slate-500">
                    Peralatan <span class="font-medium text-slate-900" x-text="deleting?.code + ' — ' + deleting?.name"></span>
                    akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
                </p>
                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <x-button variant="secondary" x-on:click="deleting = null" x-bind:disabled="busy">Batal</x-button>
                    <x-button variant="danger" x-on:click="destroy()" x-bind:disabled="busy">
                        <span x-text="busy ? 'Menghapus…' : 'Ya, hapus'"></span>
                    </x-button>
                </div>
            </div>
        </div>
    @endcan
</div>
