<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BusinessHour;
use App\Models\RequiredHeadcount;
use App\Models\Setting;
use App\Models\WeekdayClosure;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    private const DEFAULT_BUSINESS_START_TIME = '09:00';

    private const DEFAULT_BUSINESS_END_TIME = '18:00';

    private const DEFAULT_REQUIRED_COUNT = 0;

    public function run(): void
    {
        Setting::firstOrCreate(
            [],
            [
                'day_start_time' => '09:00',
                'day_end_time' => '23:00',
                'initial_view_days' => 14,
                'store_name' => null,
            ],
        );

        foreach (range(0, 6) as $dayOfWeek) {
            WeekdayClosure::firstOrCreate(
                ['day_of_week' => $dayOfWeek],
                ['is_closed' => false],
            );

            BusinessHour::firstOrCreate(
                ['day_of_week' => $dayOfWeek],
                [
                    'start_time' => self::DEFAULT_BUSINESS_START_TIME,
                    'end_time' => self::DEFAULT_BUSINESS_END_TIME,
                ],
            );

            RequiredHeadcount::firstOrCreate(
                ['day_of_week' => $dayOfWeek],
                ['required_count' => self::DEFAULT_REQUIRED_COUNT],
            );
        }
    }
}
