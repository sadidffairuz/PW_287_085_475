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
 public function test_api_response_includes_cors_header_for_week13_frontend(): void { $this->withHeader('Origin','http://localhost:5500')->getJson('/api/adventure-programs')->assertOk()->assertHeader('Access-Control-Allow-Origin','http://localhost:5500'); }
 public function test_cors_preflight_is_handled_for_week13_frontend(): void { $this->withHeaders(['Origin'=>'http://localhost:5500','Access-Control-Request-Method'=>'POST','Access-Control-Request-Headers'=>'authorization,content-type'])->options('/api/adventure-programs')->assertHeader('Access-Control-Allow-Origin','http://localhost:5500'); }
}
