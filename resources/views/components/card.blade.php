<div class="card shadow-sm mb-4">

    @isset($title)
        <div class="card-header fw-bold">
            {{ $title }}
        </div>
    @endisset

    <div class="card-body">
        {{ $slot }}
    </div>

</div>
