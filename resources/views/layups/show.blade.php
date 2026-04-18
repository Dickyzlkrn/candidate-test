<x-layouts.dashboard title="{{ $layup->name }}">
    @php
        $maxThickness = max((float) ($layup->layers->max('thickness') ?? 0), 1);
    @endphp

    <x-dashboard.breadcrumbs :items="[
        ['label' => 'Overview', 'href' => route('dashboard')],
        ['label' => 'Suppliers', 'href' => route('suppliers.index')],
        ['label' => $supplier->name, 'href' => route('suppliers.show', $supplier)],
        ['label' => $layup->name],
    ]" />

    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div>
            <p class="text-sm font-medium uppercase tracking-[0.3em] text-emerald-600">Layups</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-800">{{ $layup->name }}</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-500">
                Nested under {{ $supplier->name }}. Manage ordered layers here, including thickness, width, and angle for every ply.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('suppliers.show', $supplier) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Back to Supplier
            </a>
            <a href="{{ route('suppliers.layups.edit', [$supplier, $layup]) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                <i data-lucide="pencil" class="h-4 w-4"></i>
                Edit Layup
            </a>
            <form method="POST" action="{{ route('suppliers.layups.destroy', [$supplier, $layup]) }}" onsubmit="return confirm('Delete this layup and all nested layers?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-white px-5 py-3 text-sm font-semibold text-rose-600 shadow-sm transition hover:bg-rose-50">
                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                    Delete Layup
                </button>
            </form>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-4">
        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-400">Supplier</p>
            <p class="mt-3 text-lg font-semibold text-gray-800">{{ $supplier->name }}</p>
        </div>
        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-400">Total Layers</p>
            <p class="mt-3 text-3xl font-semibold text-gray-800">{{ $layup->layers->count() }}</p>
        </div>
        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-400">Total Thickness</p>
            <p class="mt-3 text-3xl font-semibold text-gray-800">{{ number_format($totalThickness, 2) }} mm</p>
        </div>
        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-400">Orientation Split</p>
            <p class="mt-3 text-lg font-semibold text-gray-800">{{ $longitudinalCount }} longitudinal / {{ $transverseCount }} transverse</p>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 xl:grid-cols-12">
        <div class="xl:col-span-7">
            <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">Layer composition</h2>
                        <p class="mt-2 text-sm text-gray-500">The sequence below defines the structural makeup of the selected layup.</p>
                    </div>
                    <span class="rounded-full border border-gray-100 bg-gray-50 px-4 py-2 text-sm font-medium text-gray-500">
                        {{ $layup->layers->count() }} layer records
                    </span>
                </div>

                <div class="mt-6 overflow-x-auto custom-scrollbar">
                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b border-gray-100 text-xs uppercase tracking-[0.25em] text-gray-400">
                            <tr>
                                <th class="pb-4 pr-6 font-medium">Order</th>
                                <th class="pb-4 pr-6 font-medium">Thickness</th>
                                <th class="pb-4 pr-6 font-medium">Width</th>
                                <th class="pb-4 pr-6 font-medium">Angle</th>
                                <th class="pb-4 text-right font-medium">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($layup->layers as $layer)
                                <tr class="border-b border-gray-50 last:border-0">
                                    <td class="py-5 pr-6 font-semibold text-gray-800">L{{ $layer->layer_order }}</td>
                                    <td class="py-5 pr-6 text-gray-500">{{ number_format((float) $layer->thickness, 2) }} mm</td>
                                    <td class="py-5 pr-6 text-gray-500">{{ number_format((float) $layer->width, 2) }} mm</td>
                                    <td class="py-5 pr-6 text-gray-500">{{ number_format((float) $layer->angle, 2) }}°</td>
                                    <td class="py-5 text-right">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <a href="{{ route('suppliers.layups.layers.edit', [$supplier, $layup, $layer]) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('suppliers.layups.layers.destroy', [$supplier, $layup, $layer]) }}" onsubmit="return confirm('Delete this layer?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-rose-100 px-4 py-2 text-sm font-semibold text-rose-600 transition hover:bg-rose-50">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-16 text-center">
                                        <p class="text-base font-semibold text-gray-700">No layers defined yet.</p>
                                        <p class="mt-2 text-sm text-gray-500">Add the first layer to complete the layup structure.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6 rounded-[24px] border border-dashed border-gray-200 bg-white/70 p-6 shadow-sm">
                <h3 class="text-sm font-semibold uppercase tracking-[0.25em] text-gray-400">Engineering Note</h3>
                <p class="mt-3 text-sm leading-6 text-gray-500">
                    The visual stack mirrors the actual layup order from top to bottom. Longitudinal layers are shown at full span, while transverse layers are inset to make orientation shifts easier to read during review and import verification.
                </p>
            </div>
        </div>

        <div class="xl:col-span-5">
            <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">Structure visualizer</h2>
                        <p class="mt-2 text-sm text-gray-500">Top-to-bottom schematic generated from the current layer sequence.</p>
                    </div>
                    <div class="flex flex-wrap gap-3 text-xs font-medium text-gray-500">
                        <span class="inline-flex items-center gap-2">
                            <span class="h-3 w-3 rounded-sm bg-[#ead1ab]"></span>
                            Longitudinal (0°)
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="h-3 w-3 rounded-sm bg-[#d4a46a]"></span>
                            Transverse (90°)
                        </span>
                    </div>
                </div>

                <div class="mt-8 layup-visualizer">
                    <div class="layup-visualizer__axis">
                        <span>Top<br>(Outside)</span>
                        <span>Bottom<br>(Inside)</span>
                    </div>

                    <div class="layup-visualizer__frame">
                        <div class="layup-visualizer__stack">
                            @forelse ($layup->layers as $layer)
                                @php
                                    $isTransverse = (float) $layer->angle === 90.0;
                                    $height = max(58, min(96, (int) round(((float) $layer->thickness / $maxThickness) * 96)));
                                    $width = $isTransverse ? '84%' : '100%';
                                @endphp

                                <div
                                    class="layup-visualizer__layer {{ $isTransverse ? 'layup-visualizer__layer--transverse' : 'layup-visualizer__layer--longitudinal' }}"
                                    style="--layer-height: {{ $height }}px; --layer-width: {{ $width }};"
                                >
                                    <span class="layup-visualizer__layer-label">L{{ $layer->layer_order }} ({{ number_format((float) $layer->thickness, 0) }}mm)</span>
                                    <span class="layup-visualizer__layer-icon">
                                        <i data-lucide="{{ $isTransverse ? 'rotate-cw' : 'arrow-up' }}" class="h-4 w-4"></i>
                                    </span>
                                </div>
                            @empty
                                <div class="rounded-[20px] border border-dashed border-gray-200 px-5 py-10 text-center text-sm text-gray-500">
                                    Add layers to render the structure visualizer.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">{{ $editingLayer ? 'Edit layer' : 'Add new layer' }}</h2>
                        <p class="mt-2 text-sm text-gray-500">
                            {{ $editingLayer ? 'Update the selected layer fields.' : 'Create a new layer nested under this layup.' }}
                        </p>
                    </div>
                    @if ($editingLayer)
                        <span class="rounded-full border border-amber-100 bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-700">
                            Editing L{{ $editingLayer->layer_order }}
                        </span>
                    @endif
                </div>

                <div class="mt-6">
                    @include('layups.partials.layer-form', [
                        'supplier' => $supplier,
                        'layup' => $layup,
                        'editingLayer' => $editingLayer,
                    ])
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
