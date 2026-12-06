<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\MasterUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_comerciante_receives_forbidden_response_on_master_route(): void
    {
        $merchant = User::factory()->create([
            'role' => UserRole::Comerciante,
        ]);

        $response = $this->actingAs($merchant)->get(route('master.dashboard'));

        $response->assertForbidden();
    }

    public function test_master_can_access_master_route(): void
    {
        $master = User::factory()->create([
            'role' => UserRole::Master,
        ]);

        $response = $this->actingAs($master)->get(route('master.dashboard'));

        $response->assertOk();
    }

    public function test_master_seeder_creates_a_single_master_user(): void
    {
        config([
            'master.email' => 'master@example.com',
            'master.password' => 'secure-password',
        ]);

        $seeder = new MasterUserSeeder;
        $seeder->run();
        $seeder->run();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', [
            'email' => 'master@example.com',
            'role' => UserRole::Master->value,
        ]);
    }
}
