<?php

namespace Tests;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Tests must not depend on compiled front-end assets.
        $this->withoutVite();
    }

    /**
     * Seeds the real roles and permissions, then returns a user holding the given role.
     */
    protected function userWithRole(string $role): User
    {
        $this->seed(RolePermissionSeeder::class);

        return User::factory()->create()->assignRole($role);
    }

    protected function admin(): User
    {
        return $this->userWithRole('admin');
    }

    protected function viewer(): User
    {
        return $this->userWithRole('viewer');
    }
}
