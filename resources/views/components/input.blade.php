@props(['label', 'id', 'error' => null])

<div>
    <label for="{{ $id }}" class="block text-sm font-medium text-slate-700">{{ $label }}</label>
    <input
        id="{{ $id }}"
        {{ $attributes->merge(['type' => 'text'])->class([
            'mt-1.5 block w-full rounded-lg border bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2',
            'border-slate-200 focus:border-indigo-500 focus:ring-indigo-500/30' => ! ($error && $errors->has($error)),
            'border-rose-400 focus:border-rose-500 focus:ring-rose-500/30' => $error && $errors->has($error),
        ]) }}
        @if ($error && $errors->has($error)) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
    >
    @if ($error)
        @error($error)
            <p id="{{ $id }}-error" class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
        @enderror
    @endif
</div>
