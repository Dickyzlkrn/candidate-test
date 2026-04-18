@php
    $editingLayer = $editingLayer ?? null;
    $isEditing = $editingLayer !== null;
@endphp

<form action="{{ $isEditing ? route('suppliers.layups.layers.update', [$supplier, $layup, $editingLayer]) : route('suppliers.layups.layers.store', [$supplier, $layup]) }}" method="POST" class="space-y-5">
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <div>
        <label for="layer_order" class="mb-2 block text-sm font-semibold text-gray-700">Layer order</label>
        <input
            id="layer_order"
            name="layer_order"
            type="number"
            min="1"
            value="{{ old('layer_order', $editingLayer?->layer_order) }}"
            class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-emerald-300 focus:bg-white focus:ring-4 focus:ring-emerald-100"
        >
        @error('layer_order')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="thickness" class="mb-2 block text-sm font-semibold text-gray-700">Thickness (mm)</label>
        <input
            id="thickness"
            name="thickness"
            type="number"
            step="0.01"
            min="0"
            value="{{ old('thickness', $editingLayer?->thickness) }}"
            class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-emerald-300 focus:bg-white focus:ring-4 focus:ring-emerald-100"
        >
        @error('thickness')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="width" class="mb-2 block text-sm font-semibold text-gray-700">Width (mm)</label>
        <input
            id="width"
            name="width"
            type="number"
            step="0.01"
            min="0"
            value="{{ old('width', $editingLayer?->width) }}"
            class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-emerald-300 focus:bg-white focus:ring-4 focus:ring-emerald-100"
        >
        @error('width')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="angle" class="mb-2 block text-sm font-semibold text-gray-700">Angle (degrees)</label>
        <input
            id="angle"
            name="angle"
            type="number"
            step="0.01"
            min="0"
            max="180"
            value="{{ old('angle', $editingLayer?->angle) }}"
            class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-emerald-300 focus:bg-white focus:ring-4 focus:ring-emerald-100"
        >
        @error('angle')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-wrap items-center gap-3 pt-2">
        <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">
            <i data-lucide="{{ $isEditing ? 'save' : 'circle-plus' }}" class="h-4 w-4"></i>
            {{ $isEditing ? 'Update Layer' : 'Add Layer' }}
        </button>

        @if ($isEditing)
            <a href="{{ route('suppliers.layups.show', [$supplier, $layup]) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                Cancel edit
            </a>
        @endif
    </div>
</form>
