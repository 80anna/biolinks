@props([
    'title' => null,
    'actions' => null
])

<div class="card bg-base-100 w-3/5 shadow-sm">
    <div class="card-body">

        @if($title)
            <div class="card-title mb-4">{{ $title }}</div>
        @endif

        {{ $slot }}

        @if($actions)
            <div class="card-actions mt-6 flex items-center justify-between">
                {{ $actions }}
            </div>
        @endif

    </div>
</div>    