<span style="display: inline-flex; align-items: center; gap: 0.5rem; height: 100%; font-size: 1.25rem; font-weight: 700; letter-spacing: -0.025em; line-height: 1; white-space: nowrap;">
    <img src="{{ asset('logo.png') }}" alt="" style="height: 100%; width: auto;">
    <span>işin<span style="color: #059673;">ehli</span></span>
    @if (filled($label ?? null))
        <span style="font-size: 0.75rem; font-weight: 500; letter-spacing: 0; opacity: 0.6;">{{ $label }}</span>
    @endif
</span>
