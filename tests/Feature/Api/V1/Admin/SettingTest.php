<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Throwable;

class SettingTest extends TestCase
{
    const URL = '/api/v1/admin/settings';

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
        $this->setUpMediaFile();
        $this->setUpMockData();

        Setting::truncate();
    }

    private function setUpMockData(): void
    {
        $this->requestData = [
            'settings' => [
                ['key' => 'string', 'value' => 'value string'],
                ['key' => 'array', 'value' => ['var1' => 1, 'var2' => 2]],
                ['key' => 'html', 'value' => '<b>test html</b>'],
                ['key' => 'html', 'value' => null,
                    'translations' => ['en'=>[
                        'language' => 'en',
                        'value' => 'en value string'
                    ]]
                ],
            ]
        ];

        $this->responseData = $this->requestData['settings'];
    }

    public function test_admin_setting()
    {
        /** Create */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->postJson(self::URL, $this->requestData);

        /** List */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->getJson(self::URL)
            ->assertJson(['data' => $this->responseData])
            ->assertStatus(200);
    }
}
