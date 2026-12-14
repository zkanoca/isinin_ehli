<?php

use App\Models\User;
use Livewire\Component;

new class extends Component
{
    public User $user;

    public function mount(User $user): void
    {
        $isOwner = auth()->id() === $user->id;

        abort_unless($user->isProvider() && ($user->is_listed || $isOwner || auth()->user()?->is_admin), 404);

        $this->user = $user->load('services.category');
    }

    public function render()
    {
        return $this->view()->title($this->user->name);
    }
};
?>

<div class="px-4 py-8 sm:px-6 lg:px-10">
    <a href="{{ route('home') }}" wire:navigate class="text-sm font-medium text-stone-500 hover:text-stone-900">← Tüm hizmet verenler</a>

    @if (! $user->is_listed)
        <p class="mt-4 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-900">Bu profil şu anda listede gizli; yalnızca siz görebilirsiniz. Panelinizdeki tercihlerden yayına alabilirsiniz.</p>
    @endif

    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <article class="rounded-2xl border border-stone-200 bg-white p-6 lg:col-span-2">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <x-avatar :user="$user" size="size-24 text-3xl" />
                <div>
                    <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                    @if ($user->headline)
                        <p class="mt-1 text-stone-600">{{ $user->headline }}</p>
                    @endif
                    <div class="mt-2 flex flex-wrap gap-2 text-sm text-stone-500">
                        @if ($user->location())
                            <span>📍 {{ $user->location() }}</span>
                        @endif
                        @if ($user->serves_remotely)
                            <span class="rounded-full bg-sky-50 px-2 py-0.5 font-medium text-sky-700">Online da hizmet verir</span>
                        @endif
                    </div>
                </div>
            </div>

            <h2 class="mt-8 text-lg font-semibold">Verdiği hizmetler</h2>
            @if ($user->services->isEmpty())
                <p class="mt-2 text-stone-500">Henüz hizmet eklenmemiş.</p>
            @else
                <ul class="mt-3 flex flex-wrap gap-2">
                    @foreach ($user->services as $service)
                        <li wire:key="service-{{ $service->id }}">
                            <a href="{{ route('home', ['hizmet' => $service->slug]) }}" wire:navigate class="inline-flex rounded-full bg-brand-50 px-3 py-1.5 text-sm font-medium text-brand-800 hover:bg-brand-100" title="{{ $service->category->name }}">{{ $service->name }}</a>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if ($user->bio)
                <h2 class="mt-8 text-lg font-semibold">Hakkında</h2>
                <div class="mt-2 whitespace-pre-line text-stone-700">{{ $user->bio }}</div>
            @endif
        </article>

        <aside class="h-fit rounded-2xl border border-stone-200 bg-white p-6 lg:sticky lg:top-24">
            <h2 class="text-lg font-semibold">İletişim</h2>

            @auth
                @php
                    $contacts = array_filter([
                        $user->show_phone && $user->phone ? ['label' => 'Telefon', 'value' => $user->phone, 'href' => 'tel:'.preg_replace('/[^\d+]/', '', $user->phone)] : null,
                        $user->show_whatsapp && $user->whatsappUrl() ? ['label' => 'WhatsApp', 'value' => $user->whatsapp, 'href' => $user->whatsappUrl()] : null,
                        $user->show_email ? ['label' => 'E-posta', 'value' => $user->email, 'href' => 'mailto:'.$user->email] : null,
                        $user->website ? ['label' => 'Web sitesi', 'value' => preg_replace('#^https?://#', '', $user->website), 'href' => $user->website] : null,
                    ]);
                @endphp

                @if ($contacts === [])
                    <p class="mt-3 text-sm text-stone-500">Bu hizmet veren iletişim bilgilerini paylaşmamış.</p>
                @else
                    <dl class="mt-4 space-y-3">
                        @foreach ($contacts as $contact)
                            <div>
                                <dt class="text-xs font-medium tracking-wide text-stone-500 uppercase">{{ $contact['label'] }}</dt>
                                <dd><a href="{{ $contact['href'] }}" @if (str_starts_with($contact['href'], 'http')) target="_blank" rel="noopener nofollow" @endif class="font-medium break-all text-brand-700 hover:underline">{{ $contact['value'] }}</a></dd>
                            </div>
                        @endforeach
                    </dl>
                    <p class="mt-5 text-xs text-stone-500">{{ config('app.name') }} aracılık ücreti almaz; anlaşmayı doğrudan hizmet verenle yaparsınız.</p>
                @endif
            @else
                <div class="mt-4 rounded-xl bg-stone-50 p-4">
                    <div class="space-y-2 select-none" aria-hidden="true">
                        <div class="h-4 w-40 rounded bg-stone-200"></div>
                        <div class="h-4 w-32 rounded bg-stone-200"></div>
                        <div class="h-4 w-48 rounded bg-stone-200"></div>
                    </div>
                    <p class="mt-4 text-sm text-stone-700">İletişim bilgilerini görmek için ücretsiz üye olun ya da giriş yapın.</p>
                    <div class="mt-4 flex flex-col gap-2">
                        <a href="{{ route('filament.panel.auth.register') }}" class="rounded-xl bg-brand-700 px-4 py-2.5 text-center font-semibold text-white hover:bg-brand-800">Ücretsiz üye ol</a>
                        <a href="{{ route('filament.panel.auth.login') }}" class="rounded-xl border border-stone-300 px-4 py-2.5 text-center font-medium hover:bg-stone-50">Giriş yap</a>
                    </div>
                </div>
            @endauth
        </aside>
    </div>
</div>
