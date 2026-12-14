@props(['provider'])

@php
    $services = $provider->services;
    $visible = $services->take(4);
@endphp

<a href="{{ route('providers.show', $provider) }}" wire:navigate
   {{ $attributes->class('group flex h-full flex-col rounded-2xl border border-stone-200 bg-white p-5 shadow-xs transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-md') }}>
    <div class="flex items-start gap-4">
        <x-avatar :user="$provider" size="size-16 text-lg" />
        <div class="min-w-0">
            <h3 class="truncate text-base font-semibold group-hover:text-brand-700">{{ $provider->name }}</h3>
            @if ($provider->headline)
                <p class="mt-0.5 line-clamp-2 text-sm text-stone-600">{{ $provider->headline }}</p>
            @endif
        </div>
    </div>

    <ul class="mt-4 flex flex-wrap gap-1.5" aria-label="Verdiği hizmetler">
        @foreach ($visible as $service)
            <li class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-800">{{ $service->name }}</li>
        @endforeach
        @if ($services->count() > $visible->count())
            <li class="rounded-full bg-stone-100 px-2.5 py-1 text-xs font-medium text-stone-600">+{{ $services->count() - $visible->count() }}</li>
        @endif
    </ul>

    <div class="mt-auto flex items-center justify-between gap-2 pt-4 text-xs text-stone-500">
        <span class="flex items-center gap-1 truncate">
            @if ($provider->location())
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                <span class="truncate">{{ $provider->location() }}</span>
            @endif
        </span>
        @if ($provider->serves_remotely)
            <span class="shrink-0 rounded-full bg-sky-50 px-2 py-0.5 font-medium text-sky-700">Online da hizmet verir</span>
        @endif
    </div>
</a>
