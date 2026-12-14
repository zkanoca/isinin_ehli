<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Panel\Auth\Register;
use App\Filament\Panel\Pages\MyProfile;
use App\Models\Service;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class MemberPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('panel');
    }

    public function test_visitor_can_register_as_a_provider(): void
    {
        Livewire::test(Register::class)
            ->fillForm([
                'role' => UserRole::Provider->value,
                'name' => 'Yeni Usta',
                'email' => 'yeni@example.com',
                'password' => 'gizli-parola-123',
                'passwordConfirmation' => 'gizli-parola-123',
            ])
            ->call('register')
            ->assertHasNoFormErrors();

        $user = User::query()->where('email', 'yeni@example.com')->firstOrFail();
        $this->assertSame(UserRole::Provider, $user->role);
        $this->assertFalse($user->is_admin);
        $this->assertAuthenticatedAs($user);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/panel')->assertRedirect('/panel/login');
    }

    public function test_every_member_can_open_their_panel(): void
    {
        $this->actingAs(User::factory()->customer()->create())->get('/panel')->assertOk();
        $this->actingAs(User::factory()->provider()->create())->get('/panel/profilim')->assertOk();
    }

    public function test_only_admins_can_open_the_admin_panel(): void
    {
        $this->actingAs(User::factory()->provider()->create())->get('/admin')->assertForbidden();

        $admin = User::factory()->admin()->create();

        foreach (['/admin', '/admin/users', '/admin/categories', '/admin/services', '/admin/tips'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_provider_saves_profile_and_becomes_searchable_by_new_services(): void
    {
        $provider = User::factory()->provider()->create(['name' => 'Kemal Usta']);
        $service = Service::factory()->create(['name' => 'Klima montajı', 'keywords' => 'klima gaz']);

        $this->actingAs($provider);

        Livewire::test(MyProfile::class)
            ->fillForm([
                'headline' => 'Klima ustası',
                'city' => 'Antalya',
                'services' => [(string) $service->id],
                'show_phone' => false,
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $provider->refresh();
        $this->assertSame('Antalya', $provider->city);
        $this->assertFalse($provider->show_phone);
        $this->assertTrue($provider->services->contains($service));
        $this->assertTrue(User::query()->search('klima antalya')->whereKey($provider->id)->exists());
    }

    public function test_member_uploads_a_profile_photo(): void
    {
        Storage::fake('public');
        $provider = User::factory()->provider()->create();
        $provider->services()->attach(Service::factory()->create());

        $this->actingAs($provider);

        Livewire::test(MyProfile::class)
            ->fillForm(['avatar_path' => UploadedFile::fake()->image('foto.jpg', 400, 400)])
            ->call('save')
            ->assertHasNoFormErrors();

        $path = $provider->refresh()->avatar_path;
        $this->assertStringStartsWith('avatars/', $path);
        Storage::disk('public')->assertExists($path);
        $this->get(route('providers.show', $provider))->assertSee('/storage/'.$path);
    }

    public function test_provider_must_choose_at_least_one_service(): void
    {
        $this->actingAs(User::factory()->provider()->create());

        Livewire::test(MyProfile::class)
            ->fillForm(['services' => []])
            ->call('save')
            ->assertHasFormErrors(['services' => 'required']);
    }

    public function test_customer_can_switch_to_provider_from_profile(): void
    {
        $customer = User::factory()->customer()->create();
        $service = Service::factory()->create();

        $this->actingAs($customer);

        Livewire::test(MyProfile::class)
            ->fillForm([
                'role' => UserRole::Provider->value,
                'services' => [(string) $service->id],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue($customer->refresh()->isProvider());
        $this->assertTrue(User::query()->listedProviders()->whereKey($customer->id)->exists());
    }
}
