<x-layouts.dashboard title="Create Layup">
    <x-dashboard.breadcrumbs :items="[
        ['label' => 'Overview', 'href' => route('dashboard')],
        ['label' => 'Suppliers', 'href' => route('suppliers.index')],
        ['label' => $supplier->name, 'href' => route('suppliers.show', $supplier)],
        ['label' => 'Add Layup'],
    ]" />

    <div class="mb-8">
        <p class="text-sm font-medium uppercase tracking-[0.3em] text-emerald-600">Layups</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-800">Create layup for {{ $supplier->name }}</h1>
        <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-500">
            Add a named layup under this supplier. Layers can then be created, edited, and imported inside the layup detail view.
        </p>
    </div>

    @include('layups.partials.form', [
        'action' => route('suppliers.layups.store', $supplier),
        'method' => 'POST',
        'submitLabel' => 'Save Layup',
        'cancelRoute' => route('suppliers.show', $supplier),
    ])
</x-layouts.dashboard>
