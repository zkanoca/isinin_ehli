<?php

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Kategoriler')] class extends Component
{
    /**
     * @return Collection<int, Category>
     */
    #[Computed]
    public function categories(): Collection
    {
        return Category::query()
            ->orderBy('sort_order')
            ->with(['services' => fn ($query) => $query->withCount(['users' => fn (Builder $users) => $users->listedProviders()])])
            ->get();
    }
};
?>

<div class="px-4 py-8 sm:px-6 lg:px-10">
    <div class="max-w-2xl">
        <h1 class="text-3xl font-bold tracking-tight">Kategoriler</h1>
        <p class="mt-2 text-stone-600">Aradığınızı yazarak bulmak en hızlısı; ama göz atmak isterseniz tüm hizmetler burada. Bir hizmete tıklayınca o hizmeti verenler listelenir.</p>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
        @foreach ($this->categories as $category)
            <section wire:key="category-{{ $category->id }}" class="rounded-2xl border border-stone-200 bg-white p-5">
                <div class="flex items-center gap-3">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                        @if ($category->icon)
                            {{ svg($category->icon, 'size-5') }}
                        @endif
                    </span>
                    <div>
                        <h2 class="font-semibold">
                            <a href="{{ route('home', ['kategori' => $category->slug]) }}" wire:navigate class="hover:text-brand-700">{{ $category->name }}</a>
                        </h2>
                        @if ($category->description)
                            <p class="text-xs text-stone-500">{{ $category->description }}</p>
                        @endif
                    </div>
                </div>

                <ul class="mt-4 divide-y divide-stone-100">
                    @foreach ($category->services as $service)
                        <li wire:key="service-{{ $service->id }}">
                            <a href="{{ route('home', ['hizmet' => $service->slug]) }}" wire:navigate class="flex items-center justify-between py-2 text-sm hover:text-brand-700">
                                <span>{{ $service->name }}</span>
                                <span class="rounded-full bg-stone-100 px-2 py-0.5 text-xs text-stone-600">{{ $service->users_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
</div>
