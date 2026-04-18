<x-layouts.dashboard title="CLT Toolbox Overview">
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div>
            <p class="text-sm font-medium uppercase tracking-[0.3em] text-emerald-600">Overview</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-800 md:text-4xl">Cross-laminated timber management</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-500">
                Manage suppliers, nested layups, and CLT layers from one workflow. Export complete supplier packages and resolve import conflicts before they touch production data.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('suppliers.index') }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                <i data-lucide="building-2" class="h-4 w-4"></i>
                Suppliers
            </a>
            <a href="{{ route('suppliers.create') }}" class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">
                <i data-lucide="circle-plus" class="h-4 w-4"></i>
                Add Supplier
            </a>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-400">{{ $stat['label'] }}</p>
                <p class="mt-3 text-3xl font-semibold tracking-tight text-gray-800">{{ $stat['value'] }}</p>
                <p class="mt-3 text-sm leading-6 text-gray-500">{{ $stat['description'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 xl:grid-cols-12">
        <div class="xl:col-span-7">
            <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium uppercase tracking-[0.25em] text-gray-400">Pipeline Health</p>
                        <h2 class="mt-2 text-xl font-semibold text-gray-800">Layer import activity</h2>
                    </div>
                    <div class="rounded-full border border-emerald-100 bg-emerald-50 px-4 py-2 text-sm font-medium text-emerald-700">
                        JSON import supported
                    </div>
                </div>

                <div class="mt-8 h-72">
                    <canvas id="overviewChart"></canvas>
                </div>
            </div>
        </div>

        <div class="xl:col-span-5">
            <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium uppercase tracking-[0.25em] text-gray-400">Recent Layups</p>
                        <h2 class="mt-2 text-xl font-semibold text-gray-800">Latest structural configurations</h2>
                    </div>
                    <a href="{{ route('suppliers.index') }}" class="text-sm font-semibold text-emerald-600 transition hover:text-emerald-700">
                        View all suppliers
                    </a>
                </div>

                <div class="mt-6 space-y-4">
                    @forelse ($recentLayups as $layup)
                        <a href="{{ route('suppliers.layups.show', [$layup->supplier, $layup]) }}" class="block rounded-[20px] border border-gray-100 px-5 py-4 transition hover:border-emerald-100 hover:bg-emerald-50/40">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $layup->name }}</p>
                                    <p class="mt-1 text-sm text-gray-500">{{ $layup->supplier->name }}</p>
                                </div>
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                    {{ $layup->layers_count }} layers
                                </span>
                            </div>
                            <p class="mt-3 text-sm text-gray-500">
                                Total thickness {{ number_format((float) $layup->layers_sum_thickness, 2) }} mm
                            </p>
                        </a>
                    @empty
                        <div class="rounded-[20px] border border-dashed border-gray-200 px-5 py-10 text-center text-sm text-gray-500">
                            No layups yet. Create your first supplier and start building the layup hierarchy.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.25em] text-gray-400">Suppliers</p>
                <h2 class="mt-2 text-xl font-semibold text-gray-800">Newest supplier records</h2>
            </div>
            <a href="{{ route('suppliers.index') }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-gray-50 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
                Manage Suppliers
            </a>
        </div>

        <div class="mt-6 overflow-x-auto custom-scrollbar">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-gray-100 text-xs uppercase tracking-[0.25em] text-gray-400">
                    <tr>
                        <th class="pb-4 pr-6 font-medium">Supplier</th>
                        <th class="pb-4 pr-6 font-medium">Layups</th>
                        <th class="pb-4 pr-6 font-medium">Created</th>
                        <th class="pb-4 text-right font-medium">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentSuppliers as $supplier)
                        <tr class="border-b border-gray-50 last:border-0">
                            <td class="py-4 pr-6">
                                <p class="font-semibold text-gray-800">{{ $supplier->name }}</p>
                                <p class="mt-1 text-xs text-gray-400">Supplier ID #{{ $supplier->id }}</p>
                            </td>
                            <td class="py-4 pr-6 text-gray-500">{{ $supplier->layups_count }}</td>
                            <td class="py-4 pr-6 text-gray-500">{{ $supplier->created_at->format('M d, Y') }}</td>
                            <td class="py-4 text-right">
                                <a href="{{ route('suppliers.show', $supplier) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                                    Open
                                    <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-sm text-gray-500">
                                No suppliers available yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.dashboard>
