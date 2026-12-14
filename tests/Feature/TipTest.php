<?php

namespace Tests\Feature;

use App\Enums\TipStatus;
use App\Filament\Resources\Tips\Pages\ManageTips;
use App\Models\Tip;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TipTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_sends_a_tip_and_gets_a_payment_reference(): void
    {
        config(['hizmetburada.tips.iban' => 'TR00 0000 0000 0000 0000 0000 00']);
        $member = User::factory()->create(['name' => 'Destekçi Deniz']);

        $component = Livewire::actingAs($member)
            ->test('pages::tip')
            ->assertSet('senderName', 'Destekçi Deniz')
            ->set('amount', '250')
            ->set('message', 'Emeğinize sağlık')
            ->call('send')
            ->assertHasNoErrors();

        $tip = Tip::query()->sole();
        $this->assertSame($member->id, $tip->user_id);
        $this->assertSame(TipStatus::Pending, $tip->status);
        $this->assertEquals(250, $tip->amount);
        $this->assertMatchesRegularExpression('/^HB-[A-Z0-9]{6}$/', $tip->reference);

        $component->assertSee($tip->reference)->assertSee('TR00 0000 0000 0000 0000 0000 00');
    }

    public function test_guests_can_tip_too(): void
    {
        Livewire::test('pages::tip')
            ->set('amount', '50')
            ->call('send')
            ->assertHasNoErrors();

        $this->assertNull(Tip::query()->sole()->user_id);
    }

    public function test_amount_must_be_within_limits(): void
    {
        Livewire::test('pages::tip')
            ->set('amount', '1')
            ->call('send')
            ->assertHasErrors(['amount' => 'min']);

        $this->assertDatabaseCount('tips', 0);
    }

    public function test_tips_are_rate_limited(): void
    {
        $component = Livewire::test('pages::tip')->set('amount', '50');

        foreach (range(1, 5) as $attempt) {
            $component->call('send')->call('startOver');
        }

        $component->call('send')->assertHasErrors('amount');
        $this->assertDatabaseCount('tips', 5);
    }

    public function test_only_confirmed_public_tips_are_listed_as_supporters(): void
    {
        Tip::factory()->confirmed()->create(['sender_name' => 'Onaylı Ayla']);
        Tip::factory()->create(['sender_name' => 'Bekleyen Burak']);
        Tip::factory()->confirmed()->create(['sender_name' => 'Gizli Gizem', 'is_public' => false]);

        $this->get(route('tip'))
            ->assertSee('Onaylı Ayla')
            ->assertDontSee('Bekleyen Burak')
            ->assertDontSee('Gizli Gizem');
    }

    public function test_admin_confirms_a_received_payment(): void
    {
        Filament::setCurrentPanel('admin');
        $tip = Tip::factory()->create();

        Livewire::actingAs(User::factory()->admin()->create())
            ->test(ManageTips::class)
            ->callAction(TestAction::make('confirm')->table($tip));

        $tip->refresh();
        $this->assertSame(TipStatus::Confirmed, $tip->status);
        $this->assertNotNull($tip->confirmed_at);
    }
}
