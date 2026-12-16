<?php

namespace Tests\Feature;

use App\Models\Category;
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
}
