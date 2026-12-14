<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-stone-200 bg-white/95 backdrop-blur">
    <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-10">
        <a href="{{ route('home') }}" wire:navigate aria-label="{{ config('app.name') }} ana sayfa">
            <x-site.logo />
        </a>

        <nav class="hidden items-center gap-1 md:flex" aria-label="Ana menü">
            <a href="{{ route('home') }}" wire:navigate class="rounded-lg px-3 py-2 text-sm font-medium hover:bg-stone-100 {{ request()->routeIs('home') ? 'text-brand-700' : 'text-stone-700' }}">Hizmet verenler</a>
            <a href="{{ route('categories') }}" wire:navigate class="rounded-lg px-3 py-2 text-sm font-medium hover:bg-stone-100 {{ request()->routeIs('categories') ? 'text-brand-700' : 'text-stone-700' }}">Kategoriler</a>
            <a href="{{ route('tip') }}" wire:navigate class="rounded-lg px-3 py-2 text-sm font-medium hover:bg-stone-100 {{ request()->routeIs('tip') ? 'text-brand-700' : 'text-stone-700' }}">Bahşiş gönder</a>

            <span class="mx-2 h-6 w-px bg-stone-200"></span>

            @auth
                <a href="{{ route('filament.panel.pages.dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-100">Panelim</a>
                <form method="POST" action="{{ route('filament.panel.auth.logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg px-3 py-2 text-sm font-medium text-stone-500 hover:bg-stone-100">Çıkış</button>
                </form>
            @else
                <a href="{{ route('filament.panel.auth.login') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-100">Giriş yap</a>
                <a href="{{ route('filament.panel.auth.register') }}" class="rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">Ücretsiz üye ol</a>
            @endauth
        </nav>

        <button type="button" class="rounded-lg p-2 hover:bg-stone-100 md:hidden" x-on:click="open = !open" x-bind:aria-expanded="open" aria-label="Menüyü aç/kapat">
            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
        </button>
    </div>

    <nav x-cloak x-show="open" x-transition class="border-t border-stone-200 bg-white px-4 py-3 md:hidden" aria-label="Mobil menü">
        <div class="flex flex-col gap-1">
            <a href="{{ route('home') }}" wire:navigate class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100">Hizmet verenler</a>
            <a href="{{ route('categories') }}" wire:navigate class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100">Kategoriler</a>
            <a href="{{ route('tip') }}" wire:navigate class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100">Bahşiş gönder</a>
            @auth
                <a href="{{ route('filament.panel.pages.dashboard') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100">Panelim</a>
                <form method="POST" action="{{ route('filament.panel.auth.logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left font-medium text-stone-500 hover:bg-stone-100">Çıkış</button>
                </form>
            @else
                <a href="{{ route('filament.panel.auth.login') }}" class="rounded-lg px-3 py-2 font-medium hover:bg-stone-100">Giriş yap</a>
                <a href="{{ route('filament.panel.auth.register') }}" class="mt-1 rounded-lg bg-brand-700 px-3 py-2 text-center font-semibold text-white">Ücretsiz üye ol</a>
            @endauth
        </div>
    </nav>
</header>
