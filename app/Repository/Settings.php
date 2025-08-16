<?php

namespace App\Repository;

use App\Models\Setting;

class Settings
{
    private string $region;

    public function defineRegion(string $region): self
    {
        $this->region = $region;

        return $this;
    }

    public function getStringValue(string $code): string
    {
        /** @var Setting | null $findSetting */
        $findSetting = Setting::where([
            "region" => $this->region,
            "code" => $code,
        ])->first();

        return $findSetting ? $findSetting->value : "";
    }

    public function getArrayValue(string $code, array $structure): array
    {
        /** @var Setting | null $findSetting */
        $findSetting = Setting::where([
            "region" => $this->region,
            "code" => $code,
        ])->first();

        return $findSetting ? $findSetting->jsonValue : [];
    }

    public function getBoolValue(string $code, bool $isValue): bool
    {
        /** @var Setting | null $findSetting */
        $findSetting = Setting::where([
            "region" => $this->region,
            "code" => $code,
        ])->first();

        return $findSetting ? $findSetting->isValue : false;
    }
}
