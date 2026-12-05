<?php

declare(strict_types=1);

namespace Tests\Feature\Seeders;

use App\Models\BusinessHour;
use App\Models\RequiredHeadcount;
use App\Models\Setting;
use App\Models\WeekdayClosure;
use Database\Seeders\InitialDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InitialDataSeederTest extends TestCase
{
    use RefreshDatabase;

    private const EXPECTED_ROW_COUNTS = [
        'roles' => 3,
        'settings' => 1,
        'weekday_closures' => 7,
        'business_hours' => 7,
        'required_headcounts' => 7,
    ];

    private const CHANGED_DAY_OF_WEEK = 2;

    public function test_first_run_creates_initial_data(): void
    {
        $this->seed(InitialDataSeeder::class);

        $this->assertInitialRowCounts();
    }

    public function test_rerun_keeps_changed_values(): void
    {
        $this->seed(InitialDataSeeder::class);

        Setting::firstOrFail()->update(['store_name' => '変更後の店舗名', 'initial_view_days' => 7]);
        WeekdayClosure::where('day_of_week', self::CHANGED_DAY_OF_WEEK)->update(['is_closed' => true]);
        BusinessHour::where('day_of_week', self::CHANGED_DAY_OF_WEEK)
            ->update(['start_time' => '10:00:00', 'end_time' => '20:00:00']);
        RequiredHeadcount::where('day_of_week', self::CHANGED_DAY_OF_WEEK)->update(['required_count' => 3]);

        $this->seed(InitialDataSeeder::class);

        $this->assertDatabaseHas('settings', ['store_name' => '変更後の店舗名', 'initial_view_days' => 7]);
        $this->assertDatabaseHas('weekday_closures', [
            'day_of_week' => self::CHANGED_DAY_OF_WEEK,
            'is_closed' => true,
        ]);
        $this->assertDatabaseHas('business_hours', [
            'day_of_week' => self::CHANGED_DAY_OF_WEEK,
            'start_time' => '10:00:00',
            'end_time' => '20:00:00',
        ]);
        $this->assertDatabaseHas('required_headcounts', [
            'day_of_week' => self::CHANGED_DAY_OF_WEEK,
            'required_count' => 3,
        ]);
        $this->assertInitialRowCounts();
    }

    private function assertInitialRowCounts(): void
    {
        foreach (self::EXPECTED_ROW_COUNTS as $table => $count) {
            $this->assertDatabaseCount($table, $count);
        }
    }
}
