<x-layouts.dashboard title="Edit Supplier">
    <x-dashboard.breadcrumbs :items="[
        ['label' => 'Overview', 'href' => route('dashboard')],
        ['label' => 'Suppliers', 'href' => route('suppliers.index')],
        ['label' => $supplier->name, 'href' => route('suppliers.show', $supplier)],
        ['label' => 'Edit Supplier'],
    ]" />

    <div class="mb-8">
        <p class="text-sm font-medium uppercase tracking-[0.3em] text-emerald-600">Suppliers</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-800">Edit supplier</h1>
        <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-500">
            Update the supplier metadata used to group layups, layers, and import/export operations.
        </p>
    </div>

    @include('suppliers.partials.form', [
        'action' => route('suppliers.update', $supplier),
        'method' => 'PUT',
        'submitLabel' => 'Update Supplier',
        'cancelRoute' => route('suppliers.show', $supplier),
        'supplier' => $supplier,
    ])
</x-layouts.dashboard>
