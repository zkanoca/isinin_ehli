<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->firstName().' '.fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => UserRole::Customer,
            'city' => fake()->randomElement(['İstanbul', 'Ankara', 'İzmir', 'Bursa', 'Antalya']),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function customer(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Customer,
        ]);
    }

    public function provider(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Provider,
            'headline' => fake()->randomElement([
                '15 yıllık deneyim, temiz ve hızlı iş',
                'Uygun fiyat, garantili işçilik',
                'Hafta sonu da hizmet veriyorum',
                'Ücretsiz keşif, şeffaf fiyat',
                'İşini seven, titiz çalışan bir ekip',
            ]),
            'bio' => collect([
                'Yıllardır bu alanda çalışıyorum ve her işi kendi evimde yapar gibi özenle yapıyorum.',
                'Keşif ve fiyat bilgisi için bana doğrudan ulaşabilirsiniz.',
                'Hafta içi ve hafta sonu randevu ile çalışıyorum.',
                'Malzeme seçiminde yardımcı olur, işi zamanında teslim ederim.',
                'Referanslarımı görmek isterseniz paylaşabilirim.',
                'Acil işler için aynı gün dönüş yapmaya çalışıyorum.',
                'Kullandığım tüm malzemeler kaliteli ve garantilidir.',
            ])->shuffle()->take(3)->implode(' '),
            'phone' => '05'.fake()->numerify('#########'),
            'whatsapp' => '05'.fake()->numerify('#########'),
            'is_listed' => true,
        ]);
    }

    public function unlisted(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_listed' => false,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_admin' => true,
        ]);
    }
}
