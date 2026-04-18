@php
    use App\Support\DashboardNavigation;

    $activeSection = DashboardNavigation::activeSection(request()->route()?->getName());

    $primaryItems = [
        [
            'route' => route('suppliers.index'),
            'label' => 'Suppliers',
            'icon' => 'building-2',
            'active' => $activeSection === DashboardNavigation::SUPPLIERS,
        ],
        [
            'route' => route('suppliers.create'),
            'label' => 'Add Supplier',
            'icon' => 'circle-plus',
            'active' => $activeSection === DashboardNavigation::ADD_SUPPLIER,
        ],
        [
            'route' => route('profile.edit'),
            'label' => 'Profile',
            'icon' => 'user-cog',
            'active' => $activeSection === DashboardNavigation::PROFILE,
        ],
    ];
@endphp

<aside class="dashboard-sidebar">
    <a
        href="{{ route('dashboard') }}"
        class="dashboard-sidebar__item dashboard-sidebar__item--home {{ $activeSection === DashboardNavigation::OVERVIEW ? 'is-active' : '' }}"
        aria-label="Overview"
        title="Overview"
    >
        <i data-lucide="layout-grid" class="dashboard-sidebar__icon"></i>
    </a>

    <nav class="dashboard-sidebar__nav" aria-label="Primary sidebar navigation">
        @foreach ($primaryItems as $item)
            <a
                href="{{ $item['route'] }}"
                class="dashboard-sidebar__item {{ $item['active'] ? 'is-active' : '' }}"
                title="{{ $item['label'] }}"
                aria-label="{{ $item['label'] }}"
            >
                <i data-lucide="{{ $item['icon'] }}" class="dashboard-sidebar__icon"></i>
            </a>
        @endforeach
    </nav>

    <div class="dashboard-sidebar__footer">
        <form method="POST" action="{{ route('logout') }}" class="dashboard-sidebar__footer-form">
            @csrf
            <button class="dashboard-sidebar__item dashboard-sidebar__button" type="submit" title="Logout" aria-label="Logout">
                <i data-lucide="log-out" class="dashboard-sidebar__icon"></i>
            </button>
        </form>
    </div>
</aside>
