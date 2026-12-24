<?php

declare(strict_types=1);

namespace Tests\Feature\Setting;

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateSettingTest extends TestCase
{
    use RefreshDatabase;

    private const ENDPOINT = '/api/v1/settings';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);
        // Seeder の初期値（null）のままだと、更新や空への戻しが無視されてもテストが通るため、送信値と異なる値を入れておく
        Setting::firstOrFail()->update(['store_name' => '旧店舗名']);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'store_name' => '渋谷店',
        ], $overrides);
    }

    public function test_updates_store_name(): void
    {
        $user = User::factory()->create();
        $payload = $this->validPayload();

        $this->actingAs($user)
            ->putJson(self::ENDPOINT, $payload)
            ->assertNoContent();

        // assertDatabaseHas では、更新でなく行が追加された場合も通ってしまうため、先頭の1行の値で確かめる
        $this->assertSame($payload['store_name'], Setting::firstOrFail()->store_name);
    }

    public function test_empty_store_name_is_saved_as_null(): void
    {
        $user = User::factory()->create();
        $payload = $this->validPayload(['store_name' => '']);

        $this->actingAs($user)
            ->putJson(self::ENDPOINT, $payload)
            ->assertNoContent();

        $this->assertNull(Setting::firstOrFail()->store_name);
    }

    public function test_store_name_exceeding_max_length_returns_422(): void
    {
        $user = User::factory()->create();
        $payload = $this->validPayload(['store_name' => str_repeat('あ', Setting::STORE_NAME_MAX_LENGTH + 1)]);

        $this->actingAs($user)
            ->putJson(self::ENDPOINT, $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['store_name']);
    }

    public function test_unauthenticated_request_returns_401(): void
    {
        $payload = $this->validPayload();

        $this->putJson(self::ENDPOINT, $payload)
            ->assertUnauthorized();
    }

    public function test_unverified_email_returns_403(): void
    {
        $user = User::factory()->unverified()->create();
        $payload = $this->validPayload();

        $this->actingAs($user)
            ->putJson(self::ENDPOINT, $payload)
            ->assertForbidden();
    }
}
