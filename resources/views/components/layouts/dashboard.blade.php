@props([
    'title' => 'Quixotic Dashboard Template',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="h-screen w-full m-0 p-0 font-sans antialiased text-gray-900 bg-white flex flex-col overflow-hidden">
    <div class="w-full h-full flex flex-col relative">
        <x-dashboard.navbar />

        <div class="flex flex-1 overflow-hidden flex-col lg:flex-row bg-[#f4f7f6]">
            <x-dashboard.sidebar />

            <div class="flex-1 bg-[#f4f7f6] p-6 md:p-8 overflow-y-auto custom-scrollbar order-1 lg:order-none">
                @if (session('import_feedback'))
                    @php($importFeedback = session('import_feedback'))
                    <div class="mb-6 rounded-[28px] border border-emerald-100 bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">
                            <div>
                                <span class="inline-flex rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.25em] text-emerald-700">
                                    {{ $importFeedback['strategy'] }}
                                </span>
                                <h2 class="mt-3 text-xl font-semibold text-slate-900">{{ $importFeedback['title'] }}</h2>
                                <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-600">{{ $importFeedback['description'] }}</p>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
                            @foreach ($importFeedback['stats'] as $stat)
                                <div class="rounded-[20px] border border-slate-100 bg-emerald-50/50 px-4 py-4">
                                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">{{ $stat['label'] }}</p>
                                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $stat['value'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @elseif (session('status'))
                    <div class="mb-6 rounded-[24px] border border-emerald-100 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700 shadow-sm">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-[24px] border border-rose-100 bg-rose-50 px-5 py-4 text-sm text-rose-700 shadow-sm">
                        <p class="font-semibold">Please review the highlighted fields.</p>
                        <ul class="mt-2 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </div>

        {{ $floatingActions ?? '' }}
    </div>
</body>
</html>
