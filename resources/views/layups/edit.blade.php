<x-layouts.dashboard title="Edit Layup">
    <x-dashboard.breadcrumbs :items="[
        ['label' => 'Overview', 'href' => route('dashboard')],
        ['label' => 'Suppliers', 'href' => route('suppliers.index')],
        ['label' => $supplier->name, 'href' => route('suppliers.show', $supplier)],
        ['label' => $layup->name, 'href' => route('suppliers.layups.show', [$supplier, $layup])],
        ['label' => 'Edit Layup'],
    ]" />

    <div class="mb-8">
        <p class="text-sm font-medium uppercase tracking-[0.3em] text-emerald-600">Layups</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-800">Edit {{ $layup->name }}</h1>
        <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-500">
            Update the layup metadata while keeping its nested layer structure intact.
        </p>
    </div>

    @include('layups.partials.form', [
        'action' => route('suppliers.layups.update', [$supplier, $layup]),
        'method' => 'PUT',
        'submitLabel' => 'Update Layup',
        'cancelRoute' => route('suppliers.layups.show', [$supplier, $layup]),
        'layup' => $layup,
    ])
</x-layouts.dashboard>
