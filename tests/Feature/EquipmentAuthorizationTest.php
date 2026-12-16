<?php

namespace Tests\Feature;

use App\Livewire\Equipment\Create;
use App\Livewire\Equipment\Edit;
use App\Livewire\Equipment\Index;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Mandatory test 1: a Viewer cannot modify equipment (backend authorization).
 */
class EquipmentAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_viewer_cannot_update_equipment(): void
    {
        $equipment = Equipment::factory()->create(['code' => 'EQ-001', 'name' => 'Laptop']);

        Livewire::actingAs($this->viewer())
            ->test(Edit::class, ['equipment' => $equipment])
            ->assertForbidden();

        $this->get(route('equipments.edit', $equipment))->assertForbidden();

        $this->assertSame('Laptop', $equipment->fresh()->name);
    }

    public function test_update_action_is_rejected_when_permission_is_lost_after_the_form_was_opened(): void
    {
        $user = $this->admin();
        $equipment = Equipment::factory()->create(['code' => 'EQ-001', 'name' => 'Laptop']);

        $component = Livewire::actingAs($user)->test(Edit::class, ['equipment' => $equipment]);

        $user->syncRoles(['viewer']);

        $component->set('form.name', 'Laptop Dell')->call('save')->assertForbidden();

        $this->assertSame('Laptop', $equipment->fresh()->name);
    }

    public function test_viewer_cannot_create_equipment(): void
    {
        Livewire::actingAs($this->viewer())
            ->test(Create::class)
            ->assertForbidden();

        $this->get(route('equipments.create'))->assertForbidden();

        $this->assertDatabaseCount('equipments', 0);
    }

    public function test_create_action_is_rejected_when_permission_is_lost_after_the_form_was_opened(): void
    {
        $user = $this->admin();
        $category = Category::factory()->create();

        $component = Livewire::actingAs($user)->test(Create::class);

        $user->syncRoles(['viewer']);

        $component
            ->set('form.code', 'EQ-001')
            ->set('form.name', 'Laptop')
            ->set('form.category_id', (string) $category->id)
            ->call('save')
            ->assertForbidden();

        $this->assertDatabaseCount('equipments', 0);
    }

    public function test_viewer_cannot_delete_equipment(): void
    {
        $equipment = Equipment::factory()->create();

        Livewire::actingAs($this->viewer())
            ->test(Index::class)
            ->assertOk()
            ->call('delete', $equipment->id)
            ->assertForbidden();

        $this->assertDatabaseHas('equipments', ['id' => $equipment->id]);
    }

    public function test_viewer_can_open_the_listing_without_management_actions(): void
    {
        $this->actingAs($this->viewer())
            ->get(route('equipments.index'))
            ->assertOk()
            ->assertDontSee('Tambah Peralatan')
            ->assertDontSee('Hapus peralatan?');
    }

    public function test_admin_sees_management_actions_on_the_listing(): void
    {
        $this->actingAs($this->admin())
            ->get(route('equipments.index'))
            ->assertOk()
            ->assertSee('Tambah Peralatan')
            ->assertSee('Hapus peralatan?');
    }
}
