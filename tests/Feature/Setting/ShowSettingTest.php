<?php

declare(strict_types=1);

namespace Tests\Feature\Setting;

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShowSettingTest extends TestCase
{
    use RefreshDatabase;

    private const ENDPOINT = '/api/v1/settings';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);
    }

    public function test_unauthenticated_request_returns_401(): void
    {
        $this->getJson(self::ENDPOINT)
            ->assertUnauthorized();
    }

    public function test_unverified_email_returns_403(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->getJson(self::ENDPOINT)
            ->assertForbidden();
    }

    public function test_returns_store_name(): void
    {
        $user = User::factory()->create();
        // Seeder の初期値（null）のままだと、Resource が store_name を返し忘れても区別できないため値を入れる
        Setting::firstOrFail()->update(['store_name' => '渋谷店']);

        $this->actingAs($user)
            ->getJson(self::ENDPOINT)
            ->assertOk()
            ->assertJsonPath('data.store_name', '渋谷店');
    }
}
