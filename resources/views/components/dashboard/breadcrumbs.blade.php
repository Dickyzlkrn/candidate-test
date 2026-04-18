@props([
    'items' => [],
])

@if (count($items) > 0)
    <nav class="dashboard-breadcrumbs" aria-label="Breadcrumb">
        <ol class="dashboard-breadcrumbs__list">
            @foreach ($items as $item)
                @php
                    $isCurrent = $loop->last || ($item['current'] ?? false);
                    $label = $item['label'] ?? '';
                    $href = $item['href'] ?? null;
                @endphp

                <li class="dashboard-breadcrumbs__item">
                    @if (! $loop->first)
                        <span class="dashboard-breadcrumbs__separator" aria-hidden="true">/</span>
                    @endif

                    @if ($href && ! $isCurrent)
                        <a href="{{ $href }}" class="dashboard-breadcrumbs__link">
                            {{ $label }}
                        </a>
                    @else
                        <span class="dashboard-breadcrumbs__current" @if ($isCurrent) aria-current="page" @endif>
                            {{ $label }}
                        </span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
