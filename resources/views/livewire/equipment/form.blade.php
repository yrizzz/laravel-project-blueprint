{{-- Shared by the create and edit components. Expects: $heading, $description, $submitLabel, $categories. --}}
<div class="mx-auto max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('equipments.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">&larr; Kembali ke katalog</a>
        <h1 class="mt-3 text-2xl font-semibold tracking-tight">{{ $heading }}</h1>
        <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
    </div>

    <form wire:submit="save" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" novalidate>
        <div class="grid gap-5 sm:grid-cols-2">
            <x-input label="Kode" id="code" wire:model="form.code" error="form.code" placeholder="EQ-001" />
            <x-input label="Nama" id="name" wire:model="form.name" error="form.name" placeholder="Laptop" />

            <x-select label="Kategori" id="category_id" wire:model="form.category_id" error="form.category_id">
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </x-select>

            <x-select label="Status" id="status" wire:model="form.status" error="form.status">
                <option value="active">Aktif</option>
                <option value="inactive">Nonaktif</option>
            </x-select>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
            <x-button variant="secondary" :href="route('equipments.index')">Batal</x-button>
            <x-button type="submit" wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">{{ $submitLabel }}</span>
                <span wire:loading wire:target="save">Menyimpan…</span>
            </x-button>
        </div>
    </form>
</div>
