<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_is_idempotent_and_assigns_the_permission_matrix(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(2, Role::count());
        $this->assertSame(4, Permission::count());
        $this->assertSame(4, Category::count());
        $this->assertSame(2, User::count());
        $this->assertSame(10, Equipment::count());

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $viewer = User::where('email', 'viewer@example.com')->firstOrFail();

        $this->assertTrue(Hash::check('password', $admin->password));

        foreach (['equipment.view', 'equipment.create', 'equipment.update', 'equipment.delete'] as $permission) {
            $this->assertTrue($admin->can($permission));
        }

        $this->assertTrue($viewer->can('equipment.view'));
        $this->assertFalse($viewer->can('equipment.create'));
        $this->assertFalse($viewer->can('equipment.update'));
        $this->assertFalse($viewer->can('equipment.delete'));
    }

    public function test_reseeding_keeps_changes_made_to_seeded_equipment(): void
    {
        $this->seed(DatabaseSeeder::class);

        Equipment::where('code', 'EQ-001')->update(['name' => 'Laptop Baru']);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame('Laptop Baru', Equipment::where('code', 'EQ-001')->value('name'));
    }
}
