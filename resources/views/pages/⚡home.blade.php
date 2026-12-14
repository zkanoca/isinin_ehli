<?php

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use App\Support\SearchText;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

new class extends Component
{
    public const PAGE_SIZE = 24;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'kategori', except: '')]
    public string $category = '';

    #[Url(as: 'hizmet', except: '')]
    public string $service = '';

    #[Url(as: 'sehir', except: '')]
    public string $city = '';

    public int $limit = self::PAGE_SIZE;

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'category', 'service', 'city'], true)) {
            $this->limit = self::PAGE_SIZE;
        }
    }

    public function chooseCategory(string $slug): void
    {
        $this->category = $this->category === $slug ? '' : $slug;
        $this->service = '';
        $this->limit = self::PAGE_SIZE;
    }

    public function chooseService(string $slug): void
    {
        $this->service = $slug;
        $this->search = '';
        $this->limit = self::PAGE_SIZE;
    }

    public function clearFilters(): void
    {
        $this->reset('search', 'category', 'service', 'city');
        $this->limit = self::PAGE_SIZE;
    }

    public function loadMore(): void
    {
        $this->limit += self::PAGE_SIZE;
    }

    /**
     * @return Builder<User>
     */
    protected function providerQuery(): Builder
    {
        return User::query()
            ->listedProviders()
            ->search($this->search)
            ->when($this->category !== '', fn (Builder $query) => $query->whereHas('services.category', fn (Builder $category) => $category->where('slug', $this->category)))
            ->when($this->service !== '', fn (Builder $query) => $query->whereHas('services', fn (Builder $service) => $service->where('slug', $this->service)))
            ->when($this->city !== '', fn (Builder $query) => $query->where('city', $this->city));
    }

    /**
     * @return Collection<int, User>
     */
    #[Computed]
    public function providers(): Collection
    {
        return $this->providerQuery()
            ->with('services')
            ->orderByRaw('avatar_path is null')
            ->latest()
            ->limit($this->limit)
            ->get();
    }

    #[Computed]
    public function total(): int
    {
        return $this->providerQuery()->count();
    }

    /**
     * @return Collection<int, Category>
     */
    #[Computed(persist: true)]
    public function categories(): Collection
    {
        return Category::query()->orderBy('sort_order')->get();
    }

    /**
     * Services whose name or keywords match what is being typed, offered as quick filters.
     *
     * @return \Illuminate\Support\Collection<int, Service>
     */
    #[Computed]
    public function suggestions(): \Illuminate\Support\Collection
    {
        $terms = SearchText::terms($this->search);

        if ($terms === []) {
            return collect();
        }

        return Service::query()->orderBy('sort_order')->get()
            ->filter(function (Service $service) use ($terms): bool {
                $haystack = ' '.SearchText::normalize($service->name.' '.$service->keywords).' ';

                return collect($terms)->every(fn (string $term): bool => str_contains($haystack, $term));
            })
            ->take(8)
            ->values();
    }

    #[Computed]
    public function activeService(): ?Service
    {
        return $this->service !== '' ? Service::query()->where('slug', $this->service)->first() : null;
    }

    public function render()
    {
        return $this->view()->title($this->activeService?->name ?? '');
    }
};
?>

<div>
    <section class="border-b border-stone-200 bg-gradient-to-b from-brand-50 to-stone-50">
        <div class="px-4 pt-10 pb-8 sm:px-6 lg:px-10">
            <div class="mx-auto max-w-3xl text-center">
                <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Ne lazım? <span class="text-brand-700">Hemen bul, ücretsiz ulaş.</span></h1>
                <p class="mt-3 text-stone-600">Teklif ücreti yok, komisyon yok. Aradığınız hizmeti yazın, uygun hizmet verenler anında listelensin.</p>
            </div>

            <div class="mx-auto mt-7 max-w-3xl">
                <div class="flex flex-col gap-2 sm:flex-row">
                    <label class="relative flex-1">
                        <span class="sr-only">Hizmet ara</span>
                        <svg class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-stone-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                        <input type="search" wire:model.live.debounce.250ms="search" autofocus autocomplete="off"
                               placeholder="Örn. elektrikçi, boya badana, matematik dersi, web sitesi…"
                               class="w-full rounded-2xl border border-stone-300 bg-white py-4 pr-4 pl-12 text-base shadow-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                    </label>
                    <label class="sm:w-52">
                        <span class="sr-only">Şehir</span>
                        <select wire:model.live="city" class="w-full rounded-2xl border border-stone-300 bg-white px-4 py-4 text-base shadow-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                            <option value="">Tüm şehirler</option>
                            @foreach (config('hizmetburada.cities') as $cityName)
                                <option value="{{ $cityName }}">{{ $cityName }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                @if ($this->suggestions->isNotEmpty())
                    <div class="mt-3 flex flex-wrap items-center gap-2 text-sm">
                        <span class="text-stone-500">Hizmet:</span>
                        @foreach ($this->suggestions as $suggestion)
                            <button type="button" wire:key="suggestion-{{ $suggestion->id }}" wire:click="chooseService('{{ $suggestion->slug }}')"
                                    class="rounded-full border border-brand-200 bg-white px-3 py-1 font-medium text-brand-800 hover:bg-brand-50">
                                {{ $suggestion->name }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="flex gap-2 overflow-x-auto px-4 pb-5 sm:px-6 lg:px-10 [scrollbar-width:none]">
            @foreach ($this->categories as $item)
                <button type="button" wire:key="category-{{ $item->id }}" wire:click="chooseCategory('{{ $item->slug }}')"
                        @class([
                            'flex shrink-0 items-center gap-2 rounded-full border px-4 py-2 text-sm font-medium transition',
                            'border-brand-700 bg-brand-700 text-white' => $category === $item->slug,
                            'border-stone-200 bg-white text-stone-700 hover:border-brand-300' => $category !== $item->slug,
                        ])>
                    @if ($item->icon)
                        {{ svg($item->icon, 'size-4') }}
                    @endif
                    {{ $item->name }}
                </button>
            @endforeach
        </div>
    </section>

    <section class="px-4 py-8 sm:px-6 lg:px-10">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-stone-600">
                <span class="font-semibold text-stone-900">{{ $this->total }}</span> hizmet veren
                @if ($this->activeService)
                    · <span class="font-medium text-brand-800">{{ $this->activeService->name }}</span>
                @endif
                <span wire:loading class="ml-2 text-brand-700">aranıyor…</span>
            </p>

            @if ($search !== '' || $category !== '' || $service !== '' || $city !== '')
                <button type="button" wire:click="clearFilters" class="text-sm font-medium text-stone-500 underline-offset-4 hover:text-stone-900 hover:underline">Filtreleri temizle</button>
            @endif
        </div>

        @if ($this->providers->isEmpty())
            <div class="rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
                <p class="text-lg font-semibold">Aramanıza uygun hizmet veren bulunamadı.</p>
                <p class="mt-2 text-stone-600">Farklı bir kelime deneyin ya da <a href="{{ route('categories') }}" wire:navigate class="font-medium text-brand-700 underline">kategorilere göz atın</a>.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5">
                @foreach ($this->providers as $provider)
                    <x-provider-card :provider="$provider" wire:key="provider-{{ $provider->id }}" />
                @endforeach
            </div>

            @if ($this->total > $this->providers->count())
                <div class="mt-8 text-center">
                    <button type="button" wire:click="loadMore" class="rounded-xl border border-stone-300 bg-white px-6 py-3 font-medium hover:border-brand-400 hover:text-brand-800">
                        Daha fazla göster
                    </button>
                </div>
            @endif
        @endif

        @guest
            <div class="mt-12 flex flex-col items-center justify-between gap-4 rounded-2xl bg-brand-800 px-6 py-8 text-white md:flex-row">
                <div>
                    <p class="text-lg font-semibold">Hizmet mi veriyorsunuz?</p>
                    <p class="text-brand-100">Ücretsiz profil oluşturun; müşteriler size doğrudan ulaşsın. Teklif başına ücret ödemeyin.</p>
                </div>
                <a href="{{ route('filament.panel.auth.register') }}" class="shrink-0 rounded-xl bg-white px-5 py-3 font-semibold text-brand-800 hover:bg-brand-50">Ücretsiz profil oluştur</a>
            </div>
        @endguest
    </section>
</div>
