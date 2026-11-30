<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class UserRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_role_helpers()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);
        $customer = User::factory()->create(['role' => 'customer']);

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isOwner());
        $this->assertFalse($admin->isCustomer());

        $this->assertTrue($owner->isOwner());
        $this->assertFalse($owner->isAdmin());

        $this->assertTrue($customer->isCustomer());
        $this->assertFalse($customer->isAdmin());
    }
}
