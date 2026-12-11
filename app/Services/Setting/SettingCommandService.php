<?php

declare(strict_types=1);

namespace App\Services\Setting;

use App\Repositories\SettingRepository;

class SettingCommandService
{
    public function __construct(
        private readonly SettingRepository $settingRepository,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(array $data): void
    {
        $this->settingRepository->update($data);
    }
}
