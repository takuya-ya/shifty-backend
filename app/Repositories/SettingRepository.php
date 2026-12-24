<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Setting;

class SettingRepository
{
    public function find(): Setting
    {
        return Setting::firstOrFail();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(array $data): void
    {
        Setting::firstOrFail()->update($data);
    }
}
