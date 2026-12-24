<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Setting\UpdateSettingRequest;
use App\Http\Resources\SettingResource;
use App\Services\Setting\SettingCommandService;
use App\Services\Setting\SettingQueryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class SettingController extends Controller
{
    public function __construct(
        private readonly SettingQueryService $settingQueryService,
        private readonly SettingCommandService $settingCommandService,
    ) {}

    public function show(): JsonResponse
    {
        $setting = $this->settingQueryService->getSetting();

        return $this->success(data: new SettingResource($setting));
    }

    public function update(UpdateSettingRequest $request): Response
    {
        $this->settingCommandService->update($request->validated());

        return response()->noContent();
    }
}
