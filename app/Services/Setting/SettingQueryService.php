<?php

declare(strict_types=1);

namespace App\Services\Setting;

use App\Models\Setting;
use App\Repositories\SettingRepository;

class SettingQueryService
{
    public function __construct(
        private readonly SettingRepository $settingRepository,
    ) {}

    public function getSetting(): Setting
    {
        return $this->settingRepository->find();
    }
}
