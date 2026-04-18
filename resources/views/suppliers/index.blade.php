<x-layouts.dashboard title="Suppliers">
    <x-dashboard.breadcrumbs :items="[
        ['label' => 'Overview', 'href' => route('dashboard')],
        ['label' => 'Suppliers'],
    ]" />

    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div>
            <p class="text-sm font-medium uppercase tracking-[0.3em] text-emerald-600">Suppliers</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-800">Supplier registry</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-500">
                Manage timber partners and use each supplier as the root node for layup and layer hierarchies.
            </p>
        </div>

        <a href="{{ route('suppliers.create') }}" class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">
            <i data-lucide="circle-plus" class="h-4 w-4"></i>
            Add Supplier
        </a>
    </div>

    <div class="mt-8 rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <form method="GET" action="{{ route('suppliers.index') }}" class="flex w-full max-w-xl items-center gap-3 rounded-full border border-gray-100 bg-gray-50 px-4 py-3 shadow-sm">
                <i data-lucide="search" class="h-4 w-4 text-gray-400"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search suppliers by name..."
                    class="w-full bg-transparent text-sm text-gray-700 outline-none"
                >
            </form>

            <div class="rounded-full border border-gray-100 bg-gray-50 px-4 py-2 text-sm font-medium text-gray-500">
                {{ $suppliers->total() }} supplier records
            </div>
        </div>

        <div class="mt-6 overflow-x-auto custom-scrollbar">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-gray-100 text-xs uppercase tracking-[0.25em] text-gray-400">
                    <tr>
                        <th class="pb-4 pr-6 font-medium">Supplier</th>
                        <th class="pb-4 pr-6 font-medium">Total Layups</th>
                        <th class="pb-4 pr-6 font-medium">Created At</th>
                        <th class="pb-4 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr class="border-b border-gray-50 last:border-0">
                            <td class="py-5 pr-6">
                                <p class="font-semibold text-gray-800">{{ $supplier->name }}</p>
                                <p class="mt-1 text-xs text-gray-400">ID: SUP-{{ str_pad((string) $supplier->id, 4, '0', STR_PAD_LEFT) }}</p>
                            </td>
                            <td class="py-5 pr-6 text-gray-500">{{ $supplier->layups_count }}</td>
                            <td class="py-5 pr-6 text-gray-500">{{ $supplier->created_at->format('M d, Y') }}</td>
                            <td class="py-5 text-right">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('suppliers.show', $supplier) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                                        Open
                                    </a>
                                    <a href="{{ route('suppliers.edit', $supplier) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                                        Edit
                                    </a>
                                    <a href="{{ route('suppliers.export', $supplier) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                                        JSON
                                    </a>
                                    <a href="{{ route('suppliers.export', ['supplier' => $supplier, 'format' => 'csv']) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                                        CSV
                                    </a>
                                    <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" onsubmit="return confirm('Delete this supplier and all nested layups/layers?')">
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
                            <td colspan="4" class="py-16 text-center">
                                <p class="text-base font-semibold text-gray-700">No suppliers found.</p>
                                <p class="mt-2 text-sm text-gray-500">Create the first supplier to start defining layups and CLT layers.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $suppliers->links() }}
        </div>
    </div>
</x-layouts.dashboard>
