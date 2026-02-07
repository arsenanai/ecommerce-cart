<?php

declare(strict_types=1);

namespace App\Repos;

use App\Models\Setting;

class SettingRepo
{
    public function get(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }

    public function set(string $key, mixed $value): void
    {
        Setting::set($key, $value);
    }
}
