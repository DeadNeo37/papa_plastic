<?php

namespace App\DataAccess;

use App\Models\Setting;

class Settings
{
    private string $region;

    public function setRegion(string $region): self
    {
        $this->region = $region;

        return $this;
    }

    public function setStringValue(string $code, string $value): Setting
    {
        /** @var Setting | null $findSetting */
        $findSetting = Setting::where([
            "region" => $this->region,
            "code" => $code,
        ])->first();

        if ($findSetting) {
            $findSetting->value = $value;
            $findSetting->save();

            return $findSetting;
        } else {
            return Setting::create([
                "region" => $this->region,
                "code" => $code,
                "value" => $value,
                "sort" => 500,
            ]);
        }
    }

    public function setArrayValue(string $code, array $structure): Setting
    {
        /** @var Setting | null $findSetting */
        $findSetting = Setting::where([
            "region" => $this->region,
            "code" => $code,
        ])->first();

        if ($findSetting) {
            $findSetting->jsonValue = $structure;
            $findSetting->save();

            return $findSetting;
        } else {
            return Setting::create([
                "region" => $this->region,
                "code" => $code,
                'jsonValue' => $structure,
                "sort" => 500,
            ]);
        }
    }

    public function setBoolValue(string $code, bool $isValue): Setting
    {
        /** @var Setting | null $findSetting */
        $findSetting = Setting::where([
            "region" => $this->region,
            "code" => $code,
        ])->first();

        if ($findSetting) {
            $findSetting->isValue = $isValue;
            $findSetting->save();

            return $findSetting;
        } else {
            return Setting::create([
                "region" => $this->region,
                "code" => $code,
                "isValue" => $isValue,
                "sort" => 500,
            ]);
        }
    }
}
