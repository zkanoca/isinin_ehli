<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DirectoryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function providerOffering(Service $service, array $attributes = []): User
    {
        $provider = User::factory()->provider()->create($attributes);
        $provider->services()->attach($service);
        $provider->refreshSearchIndex();

        return $provider;
    }

    public function test_home_lists_only_listed_providers(): void
    {
        $listed = User::factory()->provider()->create(['name' => 'Görünen Usta']);
        User::factory()->provider()->unlisted()->create(['name' => 'Gizli Usta']);
        User::factory()->customer()->create(['name' => 'Sıradan Müşteri']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($listed->name)
            ->assertDontSee('Gizli Usta')
            ->assertDontSee('Sıradan Müşteri');
    }

    public function test_search_matches_service_keywords_regardless_of_turkish_characters_and_case(): void
    {
        $plumbing = Service::factory()->create(['name' => 'Su tesisatçısı', 'keywords' => 'musluk kaçak']);
        $painting = Service::factory()->create(['name' => 'Boya badana', 'keywords' => 'boyacı']);
        $plumber = $this->providerOffering($plumbing, ['name' => 'Ahmet Tesisat']);
        $painter = $this->providerOffering($painting, ['name' => 'Mehmet Boya']);

        Livewire::test('pages::home')
            ->set('search', 'TESİSATÇI')
            ->assertSee($plumber->name)
            ->assertDontSee($painter->name)
            ->set('search', 'musluk')
            ->assertSee($plumber->name)
            ->set('search', 'boyaci')
            ->assertSee($painter->name)
            ->assertDontSee($plumber->name);
    }

    public function test_every_search_word_must_match(): void
    {
        $service = Service::factory()->create(['name' => 'Elektrikçi']);
        $inAnkara = $this->providerOffering($service, ['name' => 'Ankara Elektrik', 'city' => 'Ankara']);
        $inIzmir = $this->providerOffering($service, ['name' => 'İzmir Elektrik', 'city' => 'İzmir']);

        Livewire::test('pages::home')
            ->set('search', 'elektrikci izmir')
            ->assertSee($inIzmir->name)
            ->assertDontSee($inAnkara->name);
    }

    public function test_category_service_and_city_filters(): void
    {
        $repairs = Category::factory()->create(['slug' => 'tamir']);
        $lessons = Category::factory()->create(['slug' => 'ders']);
        $computerRepair = Service::factory()->for($repairs)->create(['slug' => 'bilgisayar-tamiri']);
        $phoneRepair = Service::factory()->for($repairs)->create(['slug' => 'telefon-tamiri']);
        $maths = Service::factory()->for($lessons)->create(['slug' => 'matematik']);

        $computerTechnician = $this->providerOffering($computerRepair, ['name' => 'Bilgisayarcı Ali', 'city' => 'Bursa']);
        $phoneTechnician = $this->providerOffering($phoneRepair, ['name' => 'Telefoncu Ayşe', 'city' => 'Ankara']);
        $teacher = $this->providerOffering($maths, ['name' => 'Öğretmen Zeynep', 'city' => 'Bursa']);

        $this->get(route('home', ['kategori' => 'tamir']))
            ->assertSee($computerTechnician->name)
            ->assertSee($phoneTechnician->name)
            ->assertDontSee($teacher->name);

        $this->get(route('home', ['hizmet' => 'telefon-tamiri']))
            ->assertSee($phoneTechnician->name)
            ->assertDontSee($computerTechnician->name);

        $this->get(route('home', ['sehir' => 'Bursa']))
            ->assertSee($computerTechnician->name)
            ->assertSee($teacher->name)
            ->assertDontSee($phoneTechnician->name);
    }

    public function test_load_more_shows_the_next_page_of_providers(): void
    {
        User::factory()->provider()->count(30)->create();

        Livewire::test('pages::home')
            ->assertCount('providers', 24)
            ->call('loadMore')
            ->assertCount('providers', 30);
    }

    public function test_guests_do_not_receive_contact_details(): void
    {
        $provider = User::factory()->provider()->create([
            'phone' => '05321112233',
            'whatsapp' => '05324445566',
            'email' => 'usta@example.com',
        ]);

        $this->get(route('providers.show', $provider))
            ->assertOk()
            ->assertSee($provider->name)
            ->assertDontSee('05321112233')
            ->assertDontSee('05324445566')
            ->assertDontSee('usta@example.com')
            ->assertSee('İletişim bilgilerini görmek için');
    }

    public function test_signed_in_members_see_contact_details_the_provider_chose_to_share(): void
    {
        $provider = User::factory()->provider()->create([
            'phone' => '05321112233',
            'whatsapp' => '05324445566',
            'email' => 'usta@example.com',
            'show_phone' => true,
            'show_whatsapp' => true,
            'show_email' => false,
        ]);

        $this->actingAs(User::factory()->customer()->create())
            ->get(route('providers.show', $provider))
            ->assertOk()
            ->assertSee('05321112233')
            ->assertSee('https://wa.me/905324445566', false)
            ->assertDontSee('usta@example.com');
    }

    public function test_other_providers_can_also_see_contact_details(): void
    {
        $provider = User::factory()->provider()->create(['phone' => '05321112233']);

        $this->actingAs(User::factory()->provider()->create())
            ->get(route('providers.show', $provider))
            ->assertSee('05321112233');
    }

    public function test_unlisted_profile_is_only_visible_to_its_owner(): void
    {
        $provider = User::factory()->provider()->unlisted()->create();

        $this->get(route('providers.show', $provider))->assertNotFound();
        $this->actingAs(User::factory()->create())->get(route('providers.show', $provider))->assertNotFound();
        $this->actingAs($provider)->get(route('providers.show', $provider))->assertOk()->assertSee('listede gizli');
    }

    public function test_customers_have_no_public_profile(): void
    {
        $customer = User::factory()->customer()->create();

        $this->get(route('providers.show', $customer))->assertNotFound();
    }

    public function test_categories_page_counts_only_listed_providers(): void
    {
        $service = Service::factory()->create(['name' => 'Çilingir']);
        $this->providerOffering($service);
        $this->providerOffering($service, ['is_listed' => false]);

        Livewire::test('pages::categories')
            ->assertSee('Çilingir')
            ->assertSeeHtml('>1</span>');
    }
}
