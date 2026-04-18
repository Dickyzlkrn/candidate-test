<x-layouts.dashboard title="Import Supplier Data">
    <x-dashboard.breadcrumbs :items="[
        ['label' => 'Overview', 'href' => route('dashboard')],
        ['label' => 'Suppliers', 'href' => route('suppliers.index')],
        ['label' => $supplier->name, 'href' => route('suppliers.show', $supplier)],
        ['label' => 'Import JSON'],
    ]" />

    <div class="mb-8">
        <p class="text-sm font-medium uppercase tracking-[0.3em] text-emerald-600">Import</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-800">Import layups into {{ $supplier->name }}</h1>
        <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-500">
            Upload a JSON file containing layups and nested layers. Existing layups are matched by name under the current supplier, and layer conflicts are detected by shared layer order with different values.
        </p>
    </div>

    <form action="{{ route('suppliers.import.preview', $supplier) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            <label for="import_file" class="mb-2 block text-sm font-semibold text-gray-700">JSON import file</label>
            <input id="import_file" name="import_file" type="file" accept=".json,application/json" class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-emerald-300 focus:bg-white focus:ring-4 focus:ring-emerald-100">
            <p class="mt-3 text-sm text-gray-500">Supported format: JSON containing the supplier hierarchy.</p>
        </div>

        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-800">Conflict handling strategy</h2>
            <p class="mt-2 text-sm text-gray-500">Choose how the import should behave when an incoming layer targets the same layup and layer order but contains different values.</p>

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @php
                    $strategies = [
                        ['value' => 'manual', 'title' => 'Manual Review', 'description' => 'Open a side-by-side conflict resolution page and decide one discrepancy at a time.'],
                        ['value' => 'overwrite', 'title' => 'Overwrite Existing', 'description' => 'Incoming thickness, width, and angle replace the current layer values.'],
                        ['value' => 'skip', 'title' => 'Skip Conflicts', 'description' => 'Keep the existing layer values and import only non-conflicting records.'],
                        ['value' => 'reject', 'title' => 'Reject Entire Import', 'description' => 'Abort the import and return a detailed conflict report without applying changes.'],
                    ];
                @endphp

                @foreach ($strategies as $strategy)
                    <label class="cursor-pointer rounded-[24px] border border-gray-100 p-5 transition hover:border-emerald-200 hover:bg-emerald-50/40">
                        <span class="flex items-start gap-3">
                            <input type="radio" name="strategy" value="{{ $strategy['value'] }}" class="mt-1 h-4 w-4 border-gray-300 text-emerald-600 focus:ring-emerald-500" {{ old('strategy', 'manual') === $strategy['value'] ? 'checked' : '' }}>
                            <span class="block">
                                <span class="block text-sm font-semibold text-gray-800">{{ $strategy['title'] }}</span>
                                <span class="mt-2 block text-sm leading-6 text-gray-500">{{ $strategy['description'] }}</span>
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-800">Expected JSON shape</h2>
            <pre class="mt-4 overflow-x-auto rounded-[20px] bg-gray-900 p-5 text-sm leading-6 text-emerald-100"><code>{
  "supplier": {
    "name": "{{ $supplier->name }}"
  },
  "layups": [
    {
      "name": "Standard 3-Ply Wall",
      "layers": [
        { "layer_order": 1, "thickness": 40, "width": 1200, "angle": 0 },
        { "layer_order": 2, "thickness": 20, "width": 1200, "angle": 90 }
      ]
    }
  ]
}</code></pre>
        </div>

        @if ($rejection)
            <div class="rounded-[24px] border border-amber-100 bg-amber-50 p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-amber-800">Import rejected due to conflicts</h2>
                <p class="mt-2 text-sm text-amber-700">
                    {{ $rejection['summary']['conflicts'] }} conflict(s) detected. No records were imported.
                </p>

                <div class="mt-4 space-y-3">
                    @foreach ($rejection['conflicts'] as $conflict)
                        <div class="rounded-[20px] border border-amber-100 bg-white px-4 py-4 text-sm text-gray-700">
                            <p class="font-semibold text-gray-800">{{ $conflict['layup_name'] }} / Layer {{ $conflict['layer_order'] }}</p>
                            <p class="mt-2 text-sm text-gray-500">
                                Existing: {{ $conflict['existing']['thickness'] }}mm / {{ $conflict['existing']['width'] }}mm / {{ $conflict['existing']['angle'] }}°
                            </p>
                            <p class="mt-1 text-sm text-gray-500">
                                Incoming: {{ $conflict['incoming']['thickness'] }}mm / {{ $conflict['incoming']['width'] }}mm / {{ $conflict['incoming']['angle'] }}°
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-end gap-3">
            <a href="{{ route('suppliers.show', $supplier) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                Back
            </a>
            <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">
                <i data-lucide="upload" class="h-4 w-4"></i>
                Preview Import
            </button>
        </div>
    </form>
</x-layouts.dashboard>
