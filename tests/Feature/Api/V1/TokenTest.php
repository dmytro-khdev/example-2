<?php

namespace Tests\Feature\Api\V1;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;
use Throwable;

class TokenTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @throws Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpAdminUser();
    }

    /** @test */
    public function storeCredentialsIsValid()
    {
        $response = $this->postJson('/api/v1/tokens', [
            'email' => 'admin@admin.com',
            'password' => 'demo1234',
            'device_name' => 'testing',
            'user_type' => 'admin'
        ]);

        $response->assertStatus(Response::HTTP_CREATED)
            ->assertJsonStructure([
                'token',
            ]);
    }

    /** @test */
    public function destroy()
    {
        $admin = User::whereEmail('admin@admin.com')->first();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->deleteJson('/api/v1/tokens', [
            'device_name' => 'testing',
        ]);

        $this->assertFalse(
            $admin->tokens()->where('name', 'testing')->exists()
        );

        $response->assertStatus(Response::HTTP_NO_CONTENT);
    }

    /** @test */
    public function iam()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->get('/api/v1/iam');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'id',
                'name',
                'email',
                'email_verified_at',
                'created_at',
                'updated_at',
                'roles',
            ]);
    }

    /** @test */
    public function loginAsLogoutUsTest()
    {
        $user = User::factory()->create([
            'email' => 'test@admin.com',
            'password' => Hash::make('demo1234'),
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->post('/api/v1/login-as', [
            'user_id' => $user->id,
        ]);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'token',
            ]);

        $response2 = $this->withHeader('Authorization', 'Bearer ' . $response->getData()->token)
            ->post('/api/v1/logout-as');


        // todo check this test attentively
        $response2
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'token',
            ]);
    }
}
