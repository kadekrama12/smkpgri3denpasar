@props([
    'title' => null,
    'subtitle' => null,
    'icon' => 'folder-plus',
    'message' => 'Belum ada data.',
    'action' => null,
    'actionLabel' => null,
])

<div class="card border-0 shadow-sm">

    <div class="card-body text-center py-5">

        <div class="mb-3">
            <i class="bi bi-{{ $icon }} display-4 text-muted"></i>
        </div>

        <h3 class="fw-bold admin-empty-title">
            {{ $title ?? $message }}
        </h3>

        @if ($subtitle)
            <p class="text-muted mb-0">
                {{ $subtitle }}
            </p>
        @endif

        @if ($action && $actionLabel)
            <a href="{{ $action }}"
               class="btn btn-primary mt-3">
                <i class="bi bi-plus-lg me-1"></i>
                {{ $actionLabel }}
            </a>
        @endif

    </div>

</div>