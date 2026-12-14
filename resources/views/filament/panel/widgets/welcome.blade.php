<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex flex-col gap-4">
            <div>
                <h2 class="text-lg font-semibold">Hoş geldiniz, {{ $user->name }}!</h2>
                @if ($user->isProvider())
                    <p class="text-sm text-gray-500">
                        Profiliniz ne kadar eksiksizse müşteriler sizi o kadar kolay bulur.
                        @unless ($user->is_listed)
                            <strong>Profiliniz şu anda listede gizli.</strong>
                        @endunless
                    </p>
                @else
                    <p class="text-sm text-gray-500">Artık hizmet verenlerin iletişim bilgilerini görebilirsiniz. Hizmet de veriyorsanız Profilim sayfasından üyelik türünüzü değiştirebilirsiniz.</p>
                @endif
            </div>

            @if ($checklist !== [])
                <div>
                    <p class="text-sm font-medium">Profil durumu: {{ $completed }}/{{ count($checklist) }}</p>
                    <ul class="mt-2 grid gap-1 text-sm sm:grid-cols-2">
                        @foreach ($checklist as $label => $done)
                            <li class="flex items-center gap-2 {{ $done ? 'text-gray-400 line-through' : '' }}">
                                <x-filament::icon :icon="$done ? 'heroicon-o-check-circle' : 'heroicon-o-ellipsis-horizontal-circle'" @class(['h-5 w-5', 'text-success-600' => $done, 'text-warning-500' => ! $done]) />
                                {{ $label }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-wrap gap-2">
                <x-filament::button tag="a" :href="\App\Filament\Panel\Pages\MyProfile::getUrl()" icon="heroicon-o-user-circle">Profilimi düzenle</x-filament::button>
                @if ($user->isProvider())
                    <x-filament::button tag="a" :href="route('providers.show', $user)" target="_blank" color="gray" icon="heroicon-o-eye">Profilimi görüntüle</x-filament::button>
                @endif
                <x-filament::button tag="a" :href="route('home')" color="gray" icon="heroicon-o-magnifying-glass">Hizmet verenlere göz at</x-filament::button>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
