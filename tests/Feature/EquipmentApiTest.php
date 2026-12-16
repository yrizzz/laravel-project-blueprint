<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EquipmentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_request_receives_401_json(): void
    {
        // A plain browser-style request (no Accept: application/json) must still get JSON, not a login redirect.
        $this->get('/api/equipments')
            ->assertUnauthorized()
            ->assertHeader('Content-Type', 'application/json')
            ->assertExactJson(['success' => false, 'message' => 'Unauthenticated']);
    }

    public function test_user_without_view_permission_receives_403_json(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/api/equipments')
            ->assertForbidden()
            ->assertExactJson(['success' => false, 'message' => 'Forbidden']);
    }

    public function test_viewer_receives_the_equipment_list(): void
    {
        $category = Category::factory()->create(['name' => 'Elektronik']);
        $equipment = Equipment::factory()->for($category)->create(['code' => 'EQ-001', 'name' => 'Laptop']);

        $this->actingAs($this->viewer())
            ->get('/api/equipments')
            ->assertOk()
            ->assertExactJson([
                'success' => true,
                'message' => 'Data peralatan berhasil dimuat',
                'data' => [[
                    'id' => $equipment->id,
                    'code' => 'EQ-001',
                    'name' => 'Laptop',
                    'category' => 'Elektronik',
                    'status' => 'active',
                ]],
            ]);
    }

    public function test_admin_receives_an_empty_list_when_there_is_no_equipment(): void
    {
        $this->actingAs($this->admin())
            ->get('/api/equipments')
            ->assertOk()
            ->assertExactJson([
                'success' => true,
                'message' => 'Data peralatan berhasil dimuat',
                'data' => [],
            ]);
    }

    public function test_server_error_returns_json_without_exception_details(): void
    {
        $viewer = $this->viewer();

        // Force a real database failure inside the controller.
        Schema::drop('equipments');

        $this->actingAs($viewer)
            ->get('/api/equipments')
            ->assertStatus(500)
            ->assertExactJson(['success' => false, 'message' => 'Terjadi kesalahan pada server']);
    }
}
