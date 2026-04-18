@php
    $hasConflictPreview = isset($preview, $previewKey) && is_array($preview) && is_string($previewKey);
@endphp

@if ($isOpen)
    <div class="import-modal">
        <div class="import-modal__panel">
            <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-6 py-5">
                <div>
                    <p class="text-sm font-medium uppercase tracking-[0.3em] text-emerald-600">
                        {{ $hasConflictPreview ? 'Conflict Review' : 'Import' }}
                    </p>
                    <h2 class="mt-2 text-2xl font-semibold tracking-tight text-gray-800">
                        {{ $hasConflictPreview ? "Resolve import conflicts for {$supplier->name}" : "Import layups into {$supplier->name}" }}
                    </h2>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-gray-500">
                        {{ $hasConflictPreview
                            ? 'Review each discrepancy in a popup workflow. The JSON path is shown so you know exactly which part of the payload caused the conflict.'
                            : 'Upload a JSON file containing layups and nested layers. Existing layups are matched by name under this supplier.' }}
                    </p>
                </div>

                <a href="{{ route('suppliers.show', $supplier) }}" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-gray-100 bg-gray-50 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </a>
            </div>

            <div class="import-modal__body custom-scrollbar">
                @if ($hasConflictPreview)
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="rounded-[24px] border border-gray-100/60 bg-white p-5 shadow-sm">
                            <p class="text-sm font-medium text-gray-400">Layups in payload</p>
                            <p class="mt-3 text-3xl font-semibold text-gray-800">{{ $preview['summary']['layups_in_payload'] }}</p>
                        </div>
                        <div class="rounded-[24px] border border-gray-100/60 bg-white p-5 shadow-sm">
                            <p class="text-sm font-medium text-gray-400">Layers in payload</p>
                            <p class="mt-3 text-3xl font-semibold text-gray-800">{{ $preview['summary']['layers_in_payload'] }}</p>
                        </div>
                        <div class="rounded-[24px] border border-amber-100 bg-amber-50 p-5 shadow-sm">
                            <p class="text-sm font-medium text-amber-700">Conflicts detected</p>
                            <p class="mt-3 text-3xl font-semibold text-amber-800">{{ $preview['summary']['conflicts'] }}</p>
                        </div>
                    </div>

                    <form action="{{ route('suppliers.import.resolve', $supplier) }}" method="POST" class="mt-6 space-y-6">
                        @csrf
                        <input type="hidden" name="preview_key" value="{{ $previewKey }}">

                        <div class="flex flex-col gap-3 rounded-[24px] border border-gray-100/60 bg-white px-6 py-4 shadow-sm md:flex-row md:items-center md:justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-400">Manual resolution flow</p>
                                <p class="mt-1 text-sm font-semibold text-gray-800" data-conflict-counter></p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('suppliers.show', ['supplier' => $supplier, 'modal' => 'import']) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                                    Upload Different File
                                </a>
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
                                            <h3 class="mt-2 text-xl font-semibold text-gray-800">{{ $conflict['layup_name'] }} / Layer {{ $conflict['layer_order'] }}</h3>
                                            <p class="mt-2 text-sm text-gray-500">
                                                Conflict ditemukan karena ada perbedaan data pada layer dengan `layer_order` yang sama.
                                            </p>
                                        </div>

                                        <div class="rounded-full border border-amber-100 bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-700">
                                            {{ count($conflict['differences']) }} field difference(s)
                                        </div>
                                    </div>

                                    <div class="mt-5 rounded-[20px] border border-gray-100 bg-gray-50/80 px-4 py-4">
                                        <p class="text-xs font-semibold uppercase tracking-[0.25em] text-gray-400">JSON Path</p>
                                        <code class="mt-2 block rounded-2xl bg-slate-900 px-4 py-3 text-sm font-medium text-emerald-100">{{ $conflict['json_path'] }}</code>
                                        <div class="mt-3 flex flex-wrap gap-2">
                                            @foreach ($conflict['differences'] as $difference)
                                                <span class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600">
                                                    {{ $difference['json_path'] }}
                                                </span>
                                            @endforeach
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
                                                        <span class="mt-2 block text-sm leading-6 text-gray-500">Pertahankan data yang saat ini sudah tersimpan di database.</span>
                                                    </span>
                                                </span>
                                            </label>
                                            <label class="cursor-pointer rounded-[20px] border border-emerald-100 p-5 transition hover:border-emerald-200 hover:bg-emerald-50/40">
                                                <span class="flex items-start gap-3">
                                                    <input type="radio" name="resolutions[{{ $conflict['key'] }}]" value="accept_incoming" class="mt-1 h-4 w-4 border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                                    <span class="block">
                                                        <span class="block text-sm font-semibold text-gray-800">Accept Incoming</span>
                                                        <span class="mt-2 block text-sm leading-6 text-gray-500">Gunakan data dari JSON import untuk menggantikan nilai existing.</span>
                                                    </span>
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="import-modal__footer">
                            <a href="{{ route('suppliers.show', ['supplier' => $supplier, 'modal' => 'import']) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                                Back to Upload
                            </a>
                            <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">
                                <i data-lucide="check-check" class="h-4 w-4"></i>
                                Apply Resolutions
                            </button>
                        </div>
                    </form>
                @else
                    <form action="{{ route('suppliers.import.preview', $supplier) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
                            <label for="import_file" class="mb-2 block text-sm font-semibold text-gray-700">JSON import file</label>
                            <input id="import_file" name="import_file" type="file" accept=".json,application/json" class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-emerald-300 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                            <p class="mt-3 text-sm text-gray-500">Supported format: JSON containing the supplier hierarchy.</p>
                            @error('import_file')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
                            <h3 class="text-lg font-semibold text-gray-800">Conflict handling strategy</h3>
                            <p class="mt-2 text-sm text-gray-500">Choose how the import should behave when an incoming layer targets the same layup and layer order but contains different values.</p>

                            <div class="mt-6 grid gap-4 md:grid-cols-2">
                                @php
                                    $strategies = [
                                        ['value' => 'manual', 'title' => 'Manual Review', 'description' => 'Open a popup conflict wizard and decide one discrepancy at a time.'],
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
                            @error('strategy')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
                            <h3 class="text-lg font-semibold text-gray-800">Expected JSON shape</h3>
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
                                <h3 class="text-lg font-semibold text-amber-800">Import rejected due to conflicts</h3>
                                <p class="mt-2 text-sm text-amber-700">
                                    {{ $rejection['summary']['conflicts'] }} conflict(s) detected. No records were imported.
                                </p>

                                <div class="mt-4 space-y-3">
                                    @foreach ($rejection['conflicts'] as $conflict)
                                        <div class="rounded-[20px] border border-amber-100 bg-white px-4 py-4 text-sm text-gray-700">
                                            <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                                                <div>
                                                    <p class="font-semibold text-gray-800">{{ $conflict['layup_name'] }} / Layer {{ $conflict['layer_order'] }}</p>
                                                    <p class="mt-2 text-xs font-semibold uppercase tracking-[0.2em] text-gray-400">JSON Path</p>
                                                    <code class="mt-2 inline-flex rounded-full bg-slate-900 px-3 py-1.5 text-xs font-medium text-emerald-100">{{ $conflict['json_path'] }}</code>
                                                </div>
                                                <div class="flex flex-wrap gap-2">
                                                    @foreach ($conflict['differences'] as $difference)
                                                        <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-600">
                                                            {{ $difference['json_path'] }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <p class="mt-3 text-sm text-gray-500">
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

                        <div class="import-modal__footer">
                            <a href="{{ route('suppliers.show', $supplier) }}" class="inline-flex items-center gap-2 rounded-full border border-gray-100 bg-white px-5 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">
                                <i data-lucide="upload" class="h-4 w-4"></i>
                                Preview Import
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endif
