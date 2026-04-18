<x-layouts.dashboard title="Create Supplier">
    <x-dashboard.breadcrumbs :items="[
        ['label' => 'Overview', 'href' => route('dashboard')],
        ['label' => 'Suppliers', 'href' => route('suppliers.index')],
        ['label' => 'Add Supplier'],
    ]" />

    <div class="mb-8">
        <p class="text-sm font-medium uppercase tracking-[0.3em] text-emerald-600">Suppliers</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-800">Create supplier</h1>
        <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-500">
            Add a timber supplier as the parent record for all imported layups and nested CLT layers.
        </p>
    </div>

    @include('suppliers.partials.form', [
        'action' => route('suppliers.store'),
        'method' => 'POST',
        'submitLabel' => 'Save Supplier',
        'cancelRoute' => route('suppliers.index'),
    ])
</x-layouts.dashboard>
