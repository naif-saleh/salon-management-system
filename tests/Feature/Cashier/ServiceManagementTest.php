<?php

namespace Tests\Feature\Cashier;

use App\Livewire\Services\Index;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ServiceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_page_can_be_rendered(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/services');

        $response->assertStatus(200);
        $response->assertSeeLivewire('services.index');
    }

    public function test_services_page_requires_authentication(): void
    {
        $response = $this->get('/services');

        $response->assertRedirect('/login');
    }

    public function test_can_create_service(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('create')
            ->set('name', 'Test Service')
            ->set('description', 'Test Description')
            ->set('price', 25.00)
            ->set('durationMinutes', 30)
            ->set('isActive', true)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('services', [
            'name' => 'Test Service',
            'description' => 'Test Description',
            'price' => 25.00,
            'duration_minutes' => 30,
            'is_active' => true,
        ]);
    }

    public function test_cannot_create_service_without_required_fields(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('create')
            ->set('name', '')
            ->call('save')
            ->assertHasErrors(['name']);
    }

    public function test_can_edit_service(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['name' => 'Original Name']);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('edit', $service->id)
            ->set('name', 'Updated Name')
            ->set('price', 35.00)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'Updated Name',
            'price' => 35.00,
        ]);
    }

    public function test_can_delete_service(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create();

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('delete', $service->id);

        $this->assertDatabaseMissing('services', [
            'id' => $service->id,
        ]);
    }

    public function test_can_toggle_service_active_status(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['is_active' => true]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('toggleActive', $service->id);

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'is_active' => false,
        ]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('toggleActive', $service->id);

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'is_active' => true,
        ]);
    }

    public function test_only_active_services_appear_in_cashier(): void
    {
        $user = User::factory()->create();
        $activeService = Service::factory()->create(['is_active' => true]);
        $inactiveService = Service::factory()->create(['is_active' => false]);

        $this->actingAs($user)
            ->get('/cashier')
            ->assertSee($activeService->name)
            ->assertDontSee($inactiveService->name);
    }
}
