<?php

use App\Enums\TipStatus;
use App\Models\Tip;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Bahşiş gönder')] class extends Component
{
    public string $amount = '100';

    public string $senderName = '';

    public string $message = '';

    public bool $isPublic = true;

    public ?int $tipId = null;

    public function mount(): void
    {
        $this->senderName = (string) auth()->user()?->name;
    }

    public function chooseAmount(int $amount): void
    {
        $this->amount = (string) $amount;
    }

    public function send(): void
    {
        $limits = config('hizmetburada.tips');

        $validated = $this->validate([
            'amount' => ['required', 'numeric', 'min:'.$limits['minimum'], 'max:'.$limits['maximum']],
            'senderName' => ['nullable', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:500'],
            'isPublic' => ['boolean'],
        ], attributes: [
            'amount' => 'tutar',
            'senderName' => 'ad',
            'message' => 'mesaj',
        ]);

        $key = 'tip:'.(auth()->id() ?? request()->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'amount' => 'Çok fazla deneme yaptınız. Lütfen biraz sonra tekrar deneyin.',
            ]);
        }

        RateLimiter::hit($key, 3600);

        $tip = Tip::query()->create([
            'user_id' => auth()->id(),
            'sender_name' => filled($validated['senderName']) ? $validated['senderName'] : null,
            'amount' => $validated['amount'],
            'message' => filled($validated['message']) ? $validated['message'] : null,
            'is_public' => $validated['isPublic'],
            'status' => TipStatus::Pending,
        ]);

        $this->tipId = $tip->id;
    }

    public function startOver(): void
    {
        $this->reset('tipId', 'message');
    }

    #[Computed]
    public function tip(): ?Tip
    {
        return $this->tipId ? Tip::query()->find($this->tipId) : null;
    }

    /**
     * @return Collection<int, Tip>
     */
    #[Computed]
    public function supporters(): Collection
    {
        return Tip::query()
            ->with('user')
            ->where('status', TipStatus::Confirmed)
            ->where('is_public', true)
            ->latest('confirmed_at')
            ->limit(12)
            ->get();
    }
};
?>

<div class="px-4 py-8 sm:px-6 lg:px-10">
    <div class="mx-auto grid max-w-6xl gap-8 lg:grid-cols-5">
        <div class="lg:col-span-3">
            <h1 class="text-3xl font-bold tracking-tight">Bahşiş gönder</h1>
            <p class="mt-3 text-stone-600">
                {{ config('app.name') }} hizmet arayanlar için de, hizmet verenler için de tamamen ücretsizdir:
                teklif vermek ya da iletişim bilgisi görmek için para ödemezsiniz. Sunucu ve geliştirme masraflarına
                katkı olmak isterseniz dilediğiniz kadar bahşiş bırakabilirsiniz. Tamamen isteğe bağlıdır.
            </p>

            <div class="mt-6 rounded-2xl border border-stone-200 bg-white p-6">
                @if ($this->tip)
                    @php($tips = config('hizmetburada.tips'))
                    <h2 class="text-lg font-semibold">Teşekkürler! 💚</h2>
                    <p class="mt-2 text-stone-700">
                        <strong>{{ number_format((float) $this->tip->amount, 2, ',', '.') }} ₺</strong> tutarındaki bahşişiniz kaydedildi.
                        Ödemeyi aşağıdaki yollardan biriyle yapabilirsiniz. Açıklamaya şu kodu yazmayı unutmayın:
                    </p>
                    <p class="mt-3 inline-block rounded-xl bg-brand-50 px-4 py-2 font-mono text-xl font-bold tracking-wider text-brand-800">{{ $this->tip->reference }}</p>

                    <div class="mt-5 space-y-3 text-sm">
                        @if ($tips['iban'])
                            <div class="rounded-xl bg-stone-50 p-4">
                                <p class="font-semibold">Havale / EFT</p>
                                @if ($tips['account_holder'])<p>Alıcı: {{ $tips['account_holder'] }}</p>@endif
                                @if ($tips['bank_name'])<p>Banka: {{ $tips['bank_name'] }}</p>@endif
                                <p class="font-mono">IBAN: {{ $tips['iban'] }}</p>
                            </div>
                        @endif
                        @if ($tips['payment_url'])
                            <a href="{{ $tips['payment_url'] }}" target="_blank" rel="noopener" class="inline-flex rounded-xl bg-brand-700 px-5 py-3 font-semibold text-white hover:bg-brand-800">Kartla öde</a>
                        @endif
                        @if (! $tips['iban'] && ! $tips['payment_url'])
                            <p class="rounded-xl bg-amber-50 p-4 text-amber-900">Ödeme bilgileri yakında eklenecek. Kaydınız alındı; ilginiz için teşekkür ederiz.</p>
                        @endif
                    </div>

                    <button type="button" wire:click="startOver" class="mt-6 text-sm font-medium text-stone-500 underline-offset-4 hover:underline">Yeni bahşiş gönder</button>
                @else
                    <form wire:submit="send" class="space-y-5">
                        <fieldset>
                            <legend class="text-sm font-medium">Tutar (₺)</legend>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach (config('hizmetburada.tips.amounts') as $preset)
                                    <button type="button" wire:key="amount-{{ $preset }}" wire:click="chooseAmount({{ $preset }})"
                                            @class([
                                                'rounded-xl border px-4 py-2 font-semibold',
                                                'border-brand-700 bg-brand-700 text-white' => (string) $preset === $amount,
                                                'border-stone-300 hover:border-brand-400' => (string) $preset !== $amount,
                                            ])>{{ $preset }} ₺</button>
                                @endforeach
                                <input type="number" wire:model.live.debounce.300ms="amount" min="{{ config('hizmetburada.tips.minimum') }}" step="1"
                                       class="w-32 rounded-xl border border-stone-300 px-3 py-2 outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100" aria-label="Başka tutar">
                            </div>
                            @error('amount') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                        </fieldset>

                        <label class="block">
                            <span class="text-sm font-medium">Adınız <span class="font-normal text-stone-500">(isteğe bağlı)</span></span>
                            <input type="text" wire:model="senderName" maxlength="80" class="mt-1 w-full rounded-xl border border-stone-300 px-3 py-2 outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                            @error('senderName') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
                        </label>

                        <label class="block">
                            <span class="text-sm font-medium">Mesajınız <span class="font-normal text-stone-500">(isteğe bağlı)</span></span>
                            <textarea wire:model="message" rows="3" maxlength="500" class="mt-1 w-full rounded-xl border border-stone-300 px-3 py-2 outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"></textarea>
                            @error('message') <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span> @enderror
                        </label>

                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" wire:model="isPublic" class="size-4 rounded border-stone-300 text-brand-700">
                            Adım ve mesajım destekçiler listesinde görünebilir
                        </label>

                        <button type="submit" class="rounded-xl bg-brand-700 px-6 py-3 font-semibold text-white hover:bg-brand-800" wire:loading.attr="disabled">Devam et</button>
                    </form>
                @endif
            </div>
        </div>

        <aside class="lg:col-span-2">
            <h2 class="text-lg font-semibold">Destekçiler</h2>
            @if ($this->supporters->isEmpty())
                <p class="mt-3 text-sm text-stone-500">İlk destekçi siz olun!</p>
            @else
                <ul class="mt-3 space-y-3">
                    @foreach ($this->supporters as $supporter)
                        <li wire:key="supporter-{{ $supporter->id }}" class="rounded-xl border border-stone-200 bg-white p-4">
                            <p class="font-medium">{{ $supporter->displayName() }}</p>
                            @if ($supporter->message)
                                <p class="mt-1 text-sm text-stone-600">“{{ $supporter->message }}”</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </aside>
    </div>
</div>
