<x-layouts.dashboard title="Profile">
    <x-dashboard.breadcrumbs :items="[
        ['label' => 'Overview', 'href' => route('dashboard')],
        ['label' => 'Profile'],
    ]" />

    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div>
            <p class="text-sm font-medium uppercase tracking-[0.3em] text-emerald-600">Profile</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-gray-800">Account settings</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-500">
                Keep your profile details accurate, secure your account, and manage access from the same CLT dashboard shell.
            </p>
        </div>

        <div class="rounded-full border border-gray-100 bg-white px-4 py-2 text-sm font-medium text-gray-500 shadow-sm">
            Signed in as {{ $user->email }}
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 xl:grid-cols-2">
        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="rounded-[24px] border border-gray-100/60 bg-white p-6 shadow-sm">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <div class="mt-6 rounded-[24px] border border-rose-100/70 bg-white p-6 shadow-sm">
        @include('profile.partials.delete-user-form')
    </div>
</x-layouts.dashboard>
