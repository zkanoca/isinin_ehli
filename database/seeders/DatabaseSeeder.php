<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Tip;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the catalog, an admin account and demo members.
     */
    public function run(): void
    {
        $this->call(CatalogSeeder::class);

        User::factory()->admin()->create([
            'name' => 'Site Yöneticisi',
            'email' => 'admin@hizmetburada.test',
        ]);

        User::factory()->customer()->create([
            'name' => 'Deneme Müşteri',
            'email' => 'musteri@hizmetburada.test',
        ]);

        $services = Service::query()->get()->groupBy('category_id');

        User::factory()->provider()->create([
            'name' => 'Deneme Usta',
            'email' => 'usta@hizmetburada.test',
        ]);

        User::factory()->provider()->count(39)->create()->push(User::query()->where('email', 'usta@hizmetburada.test')->first())
            ->each(function (User $provider) use ($services): void {
                $offered = $services->random()->shuffle()->take(fake()->numberBetween(1, 3));

                if (fake()->boolean(25)) {
                    $offered->push($services->random()->random());
                }

                $provider->services()->sync($offered->pluck('id')->unique());
                $provider->refreshSearchIndex();
            });

        Tip::factory()->count(5)->confirmed()->create();
    }
}
