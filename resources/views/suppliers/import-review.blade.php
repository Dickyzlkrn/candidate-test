<x-layouts.dashboard title="Resolve Import Conflicts">
    <x-dashboard.breadcrumbs :items="[
        ['label' => 'Overview', 'href' => route('dashboard')],
        ['label' => 'Suppliers', 'href' => route('suppliers.index')],
        ['label' => $supplier->name, 'href' => route('suppliers.show', $supplier)],
        ['label' => 'Resolve Import Conflicts'],
    ]" />

    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div>
            <p class="text-sm font-medium uppercase tracking-[0.3em] text-emerald-600">Conflict Resolution</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-800">Review import discrepancies for {{ $supplier->name }}</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-500">
                Incoming layups were matched by name. For each conflicting layer order below, decide whether to keep the existing record or accept the incoming values.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <span class="rounded-full border border-amber-100 bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-700">
                {{ $preview['summary']['conflicts'] }} conflicts
            </span>
            <a href="{{ route('suppliers.import.create', $supplier) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                Upload a different file
            </a>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-400">Layups in payload</p>
            <p class="mt-3 text-3xl font-semibold text-gray-800">{{ $preview['summary']['layups_in_payload'] }}</p>
        </div>
        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-400">Layers in payload</p>
            <p class="mt-3 text-3xl font-semibold text-gray-800">{{ $preview['summary']['layers_in_payload'] }}</p>
        </div>
        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-400">New layers without conflict</p>
            <p class="mt-3 text-3xl font-semibold text-gray-800">{{ $preview['summary']['new_layers'] }}</p>
        </div>
    </div>

    <form action="{{ route('suppliers.import.resolve', $supplier) }}" method="POST" class="mt-8 space-y-6">
        @csrf
        <input type="hidden" name="preview_key" value="{{ $previewKey }}">

        <div class="flex items-center justify-between gap-3 rounded-[24px] border border-gray-100/60 bg-white px-6 py-4 shadow-sm">
            <div>
                <p class="text-sm font-medium text-gray-400">Manual resolution flow</p>
                <p class="mt-1 text-sm font-semibold text-gray-800" data-conflict-counter></p>
            </div>
            <div class="flex gap-2">
                <button type="button" data-conflict-prev class="inline-flex items-center gap-2 rounded-full border border-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    <i data-lucide="chevron-left" class="h-4 w-4"></i>
                    Previous
                </button>
                <button type="button" data-conflict-next class="inline-flex items-center gap-2 rounded-full border border-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    Next
                    <i data-lucide="chevron-right" class="h-4 w-4"></i>
                </button>
            </div>
        </div>

        @foreach ($preview['conflicts'] as $conflict)
            <div data-conflict-step class="{{ $loop->first ? '' : 'hidden' }}">
                <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <p class="text-sm font-medium uppercase tracking-[0.25em] text-gray-400">Conflict {{ $loop->iteration }}</p>
                            <h2 class="mt-2 text-xl font-semibold text-gray-800">{{ $conflict['layup_name'] }} / Layer {{ $conflict['layer_order'] }}</h2>
                            <p class="mt-2 text-sm text-gray-500">One or more fields differ between the existing record and the incoming import payload.</p>
                        </div>

                        <div class="rounded-full border border-amber-100 bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-700">
                            {{ count($conflict['differences']) }} field difference(s)
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
                        <div class="rounded-[24px] border border-gray-100 bg-gray-50/70 p-5">
                            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-gray-400">Existing Version</p>
                            <dl class="mt-5 space-y-4">
                                @foreach (['thickness', 'width', 'angle'] as $field)
                                    <div class="flex items-center justify-between rounded-2xl bg-white px-4 py-3">
                                        <dt class="text-sm font-medium text-gray-500">{{ str($field)->headline() }}</dt>
                                        <dd class="text-sm font-semibold {{ collect($conflict['differences'])->contains('field', $field) ? 'text-amber-700' : 'text-gray-800' }}">
                                            {{ $conflict['existing'][$field] }}{{ $field === 'angle' ? '°' : ' mm' }}
                                        </dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>

                        <div class="rounded-[24px] border border-emerald-100 bg-emerald-50/70 p-5">
                            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-emerald-700">Incoming Version</p>
                            <dl class="mt-5 space-y-4">
                                @foreach (['thickness', 'width', 'angle'] as $field)
                                    <div class="flex items-center justify-between rounded-2xl bg-white px-4 py-3">
                                        <dt class="text-sm font-medium text-gray-500">{{ str($field)->headline() }}</dt>
                                        <dd class="text-sm font-semibold {{ collect($conflict['differences'])->contains('field', $field) ? 'text-emerald-700' : 'text-gray-800' }}">
                                            {{ $conflict['incoming'][$field] }}{{ $field === 'angle' ? '°' : ' mm' }}
                                        </dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    </div>

                    <div class="mt-6 rounded-[24px] border border-dashed border-gray-200 px-5 py-5">
                        <p class="text-sm font-semibold text-gray-800">Choose the winning version</p>
                        <div class="mt-4 grid gap-4 md:grid-cols-2">
                            <label class="cursor-pointer rounded-[20px] border border-gray-100 p-5 transition hover:border-gray-200 hover:bg-gray-50">
                                <span class="flex items-start gap-3">
                                    <input type="radio" name="resolutions[{{ $conflict['key'] }}]" value="keep_existing" class="mt-1 h-4 w-4 border-gray-300 text-emerald-600 focus:ring-emerald-500" checked>
                                    <span class="block">
                                        <span class="block text-sm font-semibold text-gray-800">Keep Existing</span>
                                        <span class="mt-2 block text-sm leading-6 text-gray-500">Preserve the current values already saved in the database.</span>
                                    </span>
                                </span>
                            </label>
                            <label class="cursor-pointer rounded-[20px] border border-emerald-100 p-5 transition hover:border-emerald-200 hover:bg-emerald-50/40">
                                <span class="flex items-start gap-3">
                                    <input type="radio" name="resolutions[{{ $conflict['key'] }}]" value="accept_incoming" class="mt-1 h-4 w-4 border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                    <span class="block">
                                        <span class="block text-sm font-semibold text-gray-800">Accept Incoming</span>
                                        <span class="mt-2 block text-sm leading-6 text-gray-500">Replace the existing layer values with the imported record.</span>
                                    </span>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="flex flex-wrap items-center justify-end gap-3">
            <a href="{{ route('suppliers.import.create', $supplier) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">
                <i data-lucide="check-check" class="h-4 w-4"></i>
                Apply Resolutions
            </button>
        </div>
    </form>
</x-layouts.dashboard>
