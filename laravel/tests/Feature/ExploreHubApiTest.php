<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\DatabaseSeeder;
class ExploreHubApiTest extends TestCase
{
 use RefreshDatabase;
 public function test_program_catalog_is_public(): void { $this->seed(DatabaseSeeder::class); $this->getJson('/api/adventure-programs')->assertOk()->assertJsonStructure(['data']); }
 public function test_login_returns_jwt_for_seeded_admin(): void { $this->seed(DatabaseSeeder::class); $this->postJson('/api/auth/login',['email'=>'admin@explorehub.test','password'=>'password'])->assertOk()->assertJsonStructure(['token','token_type','user']); }
 public function test_booking_endpoint_requires_bearer_token(): void { $this->getJson('/api/bookings')->assertUnauthorized(); }
}
