@php
    use App\Support\DashboardNavigation;

    $activeSection = DashboardNavigation::activeSection(request()->route()?->getName());
@endphp

<div class="flex items-center justify-between px-8 py-6 bg-white z-20 border-b border-gray-50/50 relative shadow-sm">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
        <div class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center">
            <div class="w-3 h-3 bg-white rounded-sm rotate-45"></div>
        </div>
        <div>
            <span class="block text-xl font-bold text-gray-800 tracking-tight">CLT-Toolbox Test</span>
            <span class="block text-xs font-medium uppercase tracking-[0.2em] text-gray-400">DICKY ZULKARNAEN - web dev</span>
        </div>
    </a>

    <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-500">
        <a href="{{ route('dashboard') }}" class="{{ $activeSection === DashboardNavigation::OVERVIEW ? 'text-gray-800 bg-gray-100' : 'hover:text-gray-800' }} px-5 py-2.5 rounded-full transition-colors">Overview</a>
        <a href="{{ route('suppliers.index') }}" class="{{ $activeSection === DashboardNavigation::SUPPLIERS ? 'text-gray-800 bg-gray-100' : 'hover:text-gray-800' }} px-5 py-2.5 rounded-full transition-colors">Suppliers</a>
        <a href="{{ route('suppliers.create') }}" class="{{ $activeSection === DashboardNavigation::ADD_SUPPLIER ? 'text-gray-800 bg-gray-100' : 'hover:text-gray-800' }} px-5 py-2.5 rounded-full transition-colors">Add Supplier</a>
        <a href="{{ route('profile.edit') }}" class="{{ $activeSection === DashboardNavigation::PROFILE ? 'text-gray-800 bg-gray-100' : 'hover:text-gray-800' }} px-5 py-2.5 rounded-full transition-colors">Profile</a>
    </div>

    <div class="flex items-center gap-6">
        <i data-lucide="bell" class="w-5 h-5 text-gray-400 cursor-pointer hover:text-gray-600 transition-colors"></i>
        <div class="flex items-center gap-3 rounded-full border border-gray-100 bg-gray-50 px-3 py-2 shadow-sm">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-sm font-semibold text-emerald-700">
                {{ str(auth()->user()->name)->substr(0, 2)->upper() }}
            </div>
            <div class="hidden sm:block">
                <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-400">{{ auth()->user()->email }}</p>
            </div>
        </div>
    </div>
</div>
