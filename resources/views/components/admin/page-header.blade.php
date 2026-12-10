@props([
    'title',
    'subtitle' => null,
    'back' => null,
    'backLabel' => 'Kembali',
])

<div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            {{ $title }}
        </h2>

        @if ($subtitle)
            <p class="text-muted mb-0">
                {{ $subtitle }}
            </p>
        @endif

    </div>

    <div class="d-flex align-items-center gap-2">

        {{ $actions ?? '' }}

        @if ($back)
            <a href="{{ $back }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                {{ $backLabel }}
            </a>
        @endif

    </div>

</div>