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
    private const MONDAY = 1;

    private const DEFAULT_BUSINESS_START_TIME = '09:00';

    private const DEFAULT_BUSINESS_END_TIME = '18:00';

    private const DEFAULT_REQUIRED_COUNT = 0;

    public function run(): void
    {
        Setting::firstOrCreate(
            ['id' => 1],
            [
                'day_start_time' => '09:00',
                'day_end_time' => '23:00',
                'initial_view_days' => 14,
                'store_name' => 'My Store',
            ],
        );

        $weekdayClosures = [];
        foreach (range(0, 6) as $dayOfWeek) {
            $weekdayClosures[] = [
                'day_of_week' => $dayOfWeek,
                'is_closed' => $dayOfWeek === self::MONDAY,
            ];
        }
        WeekdayClosure::upsert($weekdayClosures, ['day_of_week']);

        $businessHours = [];
        foreach (range(0, 6) as $dayOfWeek) {
            $businessHours[] = [
                'day_of_week' => $dayOfWeek,
                'start_time' => self::DEFAULT_BUSINESS_START_TIME,
                'end_time' => self::DEFAULT_BUSINESS_END_TIME,
            ];
        }
        BusinessHour::upsert($businessHours, ['day_of_week']);

        $requiredHeadcounts = [];
        foreach (range(0, 6) as $dayOfWeek) {
            $requiredHeadcounts[] = [
                'day_of_week' => $dayOfWeek,
                'required_count' => self::DEFAULT_REQUIRED_COUNT,
            ];
        }
        RequiredHeadcount::upsert($requiredHeadcounts, ['day_of_week']);
    }
}
