@props(['living' => true])

<div class="hatch-divider {{ $living ? 'is-living' : '' }}" aria-hidden="true">
    <div class="hatch-divider-glow"></div>
</div>
