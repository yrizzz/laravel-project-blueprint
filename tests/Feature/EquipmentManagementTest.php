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

class EquipmentManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Mandatory test 2: a duplicate equipment code is rejected.
     */
    public function test_duplicate_equipment_code_is_rejected(): void
    {
        $existing = Equipment::factory()->create(['code' => 'EQ-001']);

        Livewire::actingAs($this->admin())
            ->test(Create::class)
            ->set('form.code', 'EQ-001')
            ->set('form.name', 'Printer')
            ->set('form.category_id', (string) $existing->category_id)
            ->set('form.status', 'active')
            ->call('save')
            ->assertHasErrors(['form.code' => 'unique'])
            ->assertNoRedirect();

        $this->assertSame(1, Equipment::where('code', 'EQ-001')->count());
        $this->assertDatabaseMissing('equipments', ['name' => 'Printer']);
    }

    /**
     * Mandatory test 3: updating without changing the code succeeds.
     */
    public function test_equipment_can_be_updated_without_changing_its_code(): void
    {
        $equipment = Equipment::factory()->create(['code' => 'EQ-001', 'name' => 'Laptop']);

        Livewire::actingAs($this->admin())
            ->test(Edit::class, ['equipment' => $equipment])
            ->assertSet('form.code', 'EQ-001')
            ->set('form.name', 'Laptop Dell')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('equipments.index'));

        $equipment->refresh();

        $this->assertSame('EQ-001', $equipment->code);
        $this->assertSame('Laptop Dell', $equipment->name);
    }

    public function test_code_cannot_be_changed_to_one_used_by_another_equipment(): void
    {
        Equipment::factory()->create(['code' => 'EQ-001']);
        $equipment = Equipment::factory()->create(['code' => 'EQ-002']);

        Livewire::actingAs($this->admin())
            ->test(Edit::class, ['equipment' => $equipment])
            ->set('form.code', 'EQ-001')
            ->call('save')
            ->assertHasErrors(['form.code' => 'unique']);

        $this->assertSame('EQ-002', $equipment->fresh()->code);
    }

    public function test_admin_can_create_equipment(): void
    {
        $category = Category::factory()->create();

        Livewire::actingAs($this->admin())
            ->test(Create::class)
            ->set('form.code', 'EQ-010')
            ->set('form.name', 'Proyektor')
            ->set('form.category_id', (string) $category->id)
            ->set('form.status', 'inactive')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('equipments.index'));

        $this->assertDatabaseHas('equipments', [
            'code' => 'EQ-010',
            'name' => 'Proyektor',
            'category_id' => $category->id,
            'status' => 'inactive',
        ]);
    }

    public function test_admin_can_delete_equipment(): void
    {
        $equipment = Equipment::factory()->create();

        Livewire::actingAs($this->admin())
            ->test(Index::class)
            ->call('delete', $equipment->id)
            ->assertDispatched('equipment-deleted');

        $this->assertDatabaseMissing('equipments', ['id' => $equipment->id]);
    }

    public function test_required_fields_are_validated(): void
    {
        Livewire::actingAs($this->admin())
            ->test(Create::class)
            ->set('form.status', '')
            ->call('save')
            ->assertHasErrors([
                'form.code' => 'required',
                'form.name' => 'required',
                'form.category_id' => 'required',
                'form.status' => 'required',
            ]);

        $this->assertDatabaseCount('equipments', 0);
    }

    public function test_invalid_category_is_rejected(): void
    {
        Livewire::actingAs($this->admin())
            ->test(Create::class)
            ->set('form.code', 'EQ-001')
            ->set('form.name', 'Laptop')
            ->set('form.category_id', '999')
            ->call('save')
            ->assertHasErrors(['form.category_id' => 'exists']);

        $this->assertDatabaseCount('equipments', 0);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $category = Category::factory()->create();

        Livewire::actingAs($this->admin())
            ->test(Create::class)
            ->set('form.code', 'EQ-001')
            ->set('form.name', 'Laptop')
            ->set('form.category_id', (string) $category->id)
            ->set('form.status', 'broken')
            ->call('save')
            ->assertHasErrors(['form.status' => 'in']);

        $this->assertDatabaseCount('equipments', 0);
    }
}
