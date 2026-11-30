<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class RoleMiddlewareRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_access_admin_routes()
    {
        $customer = User::create([
            'name' => 'Customer Test',
            'email' => 'customer_role@test.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $response = $this->actingAs($customer)->get(route('admin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_admin_can_access_admin_routes_but_not_owner_routes()
    {
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin_role@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $responseAdmin = $this->actingAs($admin)->get(route('admin.dashboard'));
        $responseAdmin->assertStatus(200);

        $responseOwner = $this->actingAs($admin)->get(route('owner.settings.index'));
        $responseOwner->assertStatus(403);
    }

    public function test_owner_can_access_owner_and_admin_routes()
    {
        $owner = User::create([
            'name' => 'Owner Test',
            'email' => 'owner_role@test.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
        ]);

        $responseAdmin = $this->actingAs($owner)->get(route('admin.dashboard'));
        $responseAdmin->assertStatus(200);

        $responseOwner = $this->actingAs($owner)->get(route('owner.settings.index'));
        $responseOwner->assertStatus(200);
    }
}
