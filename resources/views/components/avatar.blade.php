@props(['user', 'size' => 'size-16'])

@if ($url = $user->avatarUrl())
    <img src="{{ $url }}" alt="{{ $user->name }}" loading="lazy" {{ $attributes->class([$size, 'shrink-0 rounded-full object-cover ring-2 ring-white']) }}>
@else
    @php
        $palette = ['bg-brand-100 text-brand-800', 'bg-amber-100 text-amber-800', 'bg-sky-100 text-sky-800', 'bg-rose-100 text-rose-800', 'bg-violet-100 text-violet-800', 'bg-lime-100 text-lime-800'];
        $colors = $palette[$user->id % count($palette)];
    @endphp
    <span aria-hidden="true" {{ $attributes->class([$size, $colors, 'inline-flex shrink-0 items-center justify-center rounded-full font-semibold ring-2 ring-white']) }}>{{ $user->initials() }}</span>
@endif
