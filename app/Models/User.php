<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Support\SearchText;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'name', 'email', 'password', 'role', 'headline', 'bio', 'avatar_path', 'city', 'district',
    'phone', 'whatsapp', 'website', 'is_listed', 'serves_remotely', 'show_email', 'show_phone', 'show_whatsapp',
])]
#[Hidden(['password', 'remember_token', 'search_index'])]
class User extends Authenticatable implements FilamentUser, HasAvatar
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Mirrors the column defaults so a freshly created (not yet reloaded) model behaves the same.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => 'customer',
        'is_admin' => false,
        'is_listed' => true,
        'serves_remotely' => false,
        'show_email' => true,
        'show_phone' => true,
        'show_whatsapp' => true,
    ];

    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            if (blank($user->slug) || $user->isDirty('name')) {
                $user->slug = static::uniqueSlug($user->name, $user->id);
            }

            $user->search_index = $user->buildSearchIndex();
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_admin' => 'boolean',
            'is_listed' => 'boolean',
            'serves_remotely' => 'boolean',
            'show_email' => 'boolean',
            'show_phone' => 'boolean',
            'show_whatsapp' => 'boolean',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {
            'admin' => (bool) $this->is_admin,
            default => true,
        };
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatarUrl();
    }

    /**
     * @return BelongsToMany<Service, $this>
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<Tip, $this>
     */
    public function tips(): HasMany
    {
        return $this->hasMany(Tip::class);
    }

    public function isProvider(): bool
    {
        return $this->role === UserRole::Provider;
    }

    /**
     * Providers that chose to appear in the public directory.
     *
     * @param  Builder<User>  $query
     */
    public function scopeListedProviders(Builder $query): void
    {
        $query->where('role', UserRole::Provider)->where('is_listed', true);
    }

    /**
     * Every word of the phrase must appear somewhere in the provider's name, headline,
     * location, bio, services, service keywords or categories.
     *
     * @param  Builder<User>  $query
     */
    public function scopeSearch(Builder $query, ?string $phrase): void
    {
        foreach (SearchText::terms($phrase) as $term) {
            $query->where('search_index', 'like', '%'.$term.'%');
        }
    }

    public function avatarUrl(): ?string
    {
        return $this->avatar_path ? Storage::disk('public')->url($this->avatar_path) : null;
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }

    public function location(): ?string
    {
        return collect([$this->district, $this->city])->filter()->implode(', ') ?: null;
    }

    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp);

        if (blank($digits)) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '90'.substr($digits, 1);
        } elseif (strlen($digits) === 10) {
            $digits = '90'.$digits;
        }

        return 'https://wa.me/'.$digits;
    }

    /**
     * Rebuilds the stored search text; call after the provider's services change.
     */
    public function refreshSearchIndex(): void
    {
        $this->unsetRelation('services');
        $this->forceFill(['search_index' => $this->buildSearchIndex()])->saveQuietly();
    }

    protected function buildSearchIndex(): string
    {
        $services = $this->exists
            ? $this->services()->with('category')->get()
            : collect();

        $parts = [
            $this->name,
            $this->headline,
            $this->city,
            $this->district,
            $this->bio,
            $this->serves_remotely ? 'online uzaktan' : null,
            ...$services->flatMap(fn (Service $service): array => [
                $service->name,
                $service->keywords,
                $service->category?->name,
            ])->all(),
        ];

        return ' '.SearchText::normalize(implode(' ', array_filter($parts))).' ';
    }

    protected static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name, '-', 'tr') ?: 'uye';
        $slug = $base;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
