<div {{ $attributes->merge(['class' => 'alert ' . $alertClass()]) }} role="alert">
    <div style="display: flex; align-items: flex-start;">
        <span style="margin-right: 0.5rem; font-size: 1.5rem;">{{ $icon() }}</span>
        <div style="flex-grow: 1;">
            @if($message)
                <strong>{{ $message }}</strong>
            @endif
            
            @if($slot->isNotEmpty())
                <div style="margin-top: 0.25rem;">
                    {{ $slot }}
                </div>
            @endif
        </div>
    </div>
</div>