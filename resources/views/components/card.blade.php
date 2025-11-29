<div {{ $attributes->merge(['class' => 'card shadow-sm']) }}>
    @isset($header)
        <div class="card-header bg-primary text-white">
            {{ $header }}
        </div>
    @endisset

    <div class="card-body">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="card-footer bg-light">
            {{ $footer }}
        </div>
    @endisset
</div>