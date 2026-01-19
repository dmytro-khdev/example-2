<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Throwable;

class UserTest extends TestCase
{
    const URL = '/api/v1/admin/users';
    private array $requestData;
    private mixed $responseData;

    use RefreshDatabase;

    /**
     * @throws Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpAdminUser();
        $this->setUpMockData();
    }

    private function setUpMockData(): void
    {
        $role = Role::factory()->create();

        $this->requestData = [
            'name' => 'Name',
            'email' => 'Email@gmail.com',
            'roles' => [$role->id],
            'password' => 'Password',
            'status' => true,
        ];

        $this->responseData = $this->requestData;
        $this->responseData['roles'] = [$role->toArray()];
        unset($this->responseData['password']);
    }

    public function test_admin_users()
    {
        /** Create */
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->postJson(self::URL, $this->requestData);

        $entityId = $response->json('data.id');

        $response->assertJson(['data' => $this->responseData])
            ->assertStatus(201);

        /** List */
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->getJson(self::URL)
            ->assertStatus(200);

        $data = $response->json('data');
        $expected = end($data);

        foreach ($this->responseData as $key => $value) {
            if (is_string($value)) {
                $this->assertEquals($value, $expected[$key]);
            }
        }

        /** Show */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->getJson(self::URL . '/' . $entityId)
            ->assertJson(['data' => $this->responseData])
            ->assertStatus(200);

        /** Edit */
        $entity = User::factory()->create();

        $this->requestData['email'] = 'Email2@gmail.com';
        $this->responseData['email'] = 'Email2@gmail.com';

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->putJson(self::URL . '/' . $entity->id, $this->requestData)
            ->assertJson(['data' => $this->responseData])
            ->assertStatus(200);

        /** Delete */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->deleteJson(self::URL . '/' . $entityId)
            ->assertStatus(204);
    }
}
