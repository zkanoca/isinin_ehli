<footer class="mt-16 border-t border-stone-200 bg-white">
    <div class="flex flex-col gap-6 px-4 py-10 sm:px-6 md:flex-row md:items-start md:justify-between lg:px-10">
        <div class="max-w-md">
            <x-site.logo />
            <p class="mt-3 text-sm text-stone-600">
                Hizmet arayanlarla hizmet verenleri ücretsiz buluşturur. Teklif vermek için ücret yok, komisyon yok.
                Beğendiyseniz dilediğiniz kadar bahşiş bırakabilirsiniz.
            </p>
        </div>

        <div class="flex gap-12 text-sm">
            <div class="flex flex-col gap-2">
                <span class="font-semibold">Keşfet</span>
                <a href="{{ route('home') }}" wire:navigate class="text-stone-600 hover:text-brand-700">Hizmet verenler</a>
                <a href="{{ route('categories') }}" wire:navigate class="text-stone-600 hover:text-brand-700">Kategoriler</a>
            </div>
            <div class="flex flex-col gap-2">
                <span class="font-semibold">Üyelik</span>
                <a href="{{ route('filament.panel.auth.register') }}" class="text-stone-600 hover:text-brand-700">Ücretsiz üye ol</a>
                <a href="{{ route('filament.panel.auth.login') }}" class="text-stone-600 hover:text-brand-700">Giriş yap</a>
                <a href="{{ route('tip') }}" wire:navigate class="text-stone-600 hover:text-brand-700">Bahşiş gönder</a>
            </div>
        </div>
    </div>
    <div class="flex flex-col gap-2 border-t border-stone-100 px-4 py-4 text-xs text-stone-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-10">
        <span>© {{ date('Y') }} {{ config('app.name') }}</span>
        <a href="https://zkanoca.com" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 hover:text-brand-700">
            <img src="https://zkanoca.com/favicon.ico" alt="zkanoca" class="size-4" loading="lazy">
            <span>Bir zkanoca ürünüdür</span>
        </a>
    </div>
</footer>
