<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            'ホール' => 'blue',
            'キッチン' => 'green',
        ];

        foreach ($positions as $name => $color) {
            Position::firstOrCreate(['name' => $name], ['color' => $color]);
        }
    }
}
