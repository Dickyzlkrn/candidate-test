<x-layouts.dashboard title="{{ $supplier->name }}">
    <x-dashboard.breadcrumbs :items="[
        ['label' => 'Overview', 'href' => route('dashboard')],
        ['label' => 'Suppliers', 'href' => route('suppliers.index')],
        ['label' => $supplier->name],
    ]" />

    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div>
            <p class="text-sm font-medium uppercase tracking-[0.3em] text-emerald-600">Suppliers</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-800">{{ $supplier->name }}</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-500">
                Parent record for nested layups and layers. Import and export from here to keep the full supplier hierarchy together.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('suppliers.edit', $supplier) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                <i data-lucide="pencil" class="h-4 w-4"></i>
                Edit Supplier
            </a>
            <a href="{{ route('suppliers.show', ['supplier' => $supplier, 'modal' => 'import']) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                <i data-lucide="file-up" class="h-4 w-4"></i>
                Import JSON
            </a>
            <a href="{{ route('suppliers.export', $supplier) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                <i data-lucide="download" class="h-4 w-4"></i>
                Export JSON
            </a>
            <a href="{{ route('suppliers.export', ['supplier' => $supplier, 'format' => 'csv']) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                <i data-lucide="file-spreadsheet" class="h-4 w-4"></i>
                Export CSV
            </a>
            <a href="{{ route('suppliers.layups.create', $supplier) }}" class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">
                <i data-lucide="layers-3" class="h-4 w-4"></i>
                Add Layup
            </a>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-400">Total Layups</p>
            <p class="mt-3 text-3xl font-semibold text-gray-800">{{ $supplier->layups_count }}</p>
        </div>
        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-400">Total Layers</p>
            <p class="mt-3 text-3xl font-semibold text-gray-800">{{ $layerCount }}</p>
        </div>
        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-400">Latest Layup Update</p>
            <p class="mt-3 text-lg font-semibold text-gray-800">{{ $latestLayupUpdate?->format('M d, Y') ?? 'No layups yet' }}</p>
        </div>
    </div>

    <div class="mt-8 rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Associated layups</h2>
                <p class="mt-2 text-sm text-gray-500">Each layup remains nested under this supplier and owns its own ordered CLT layers.</p>
            </div>

            <form method="GET" action="{{ route('suppliers.show', $supplier) }}" class="flex w-full max-w-md items-center gap-3 rounded-full border border-gray-100 bg-gray-50 px-4 py-3 shadow-sm">
                <i data-lucide="search" class="h-4 w-4 text-gray-400"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search layups by name..."
                    class="w-full bg-transparent text-sm text-gray-700 outline-none"
                >
            </form>
        </div>

        <div class="mt-6 overflow-x-auto custom-scrollbar">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-gray-100 text-xs uppercase tracking-[0.25em] text-gray-400">
                    <tr>
                        <th class="pb-4 pr-6 font-medium">Layup</th>
                        <th class="pb-4 pr-6 font-medium">Layers</th>
                        <th class="pb-4 pr-6 font-medium">Total Thickness</th>
                        <th class="pb-4 pr-6 font-medium">Updated</th>
                        <th class="pb-4 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($layups as $layup)
                        <tr class="border-b border-gray-50 last:border-0">
                            <td class="py-5 pr-6">
                                <p class="font-semibold text-gray-800">{{ $layup->name }}</p>
                                <p class="mt-1 text-xs text-gray-400">Layup ID #{{ $layup->id }}</p>
                            </td>
                            <td class="py-5 pr-6 text-gray-500">{{ $layup->layers_count }}</td>
                            <td class="py-5 pr-6 text-gray-500">{{ number_format((float) $layup->layers_sum_thickness, 2) }} mm</td>
                            <td class="py-5 pr-6 text-gray-500">{{ $layup->updated_at->format('M d, Y') }}</td>
                            <td class="py-5 text-right">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('suppliers.layups.show', [$supplier, $layup]) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                                        Open
                                    </a>
                                    <a href="{{ route('suppliers.layups.edit', [$supplier, $layup]) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('suppliers.layups.destroy', [$supplier, $layup]) }}" onsubmit="return confirm('Delete this layup and all its layers?')">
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
                                <p class="text-base font-semibold text-gray-700">No layups found.</p>
                                <p class="mt-2 text-sm text-gray-500">Create the first layup for this supplier to start structuring CLT layers.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $layups->links() }}
        </div>
    </div>

    @include('suppliers.partials.import-modal', [
        'supplier' => $supplier,
        'rejection' => $importRejection,
        'preview' => $importPreview,
        'previewKey' => $importPreviewKey,
        'isOpen' => $isImportModalOpen || $importPreview !== null || $errors->has('import_file') || $errors->has('strategy'),
    ])
</x-layouts.dashboard>
