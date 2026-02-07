<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingResource;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return SettingResource::collection(Setting::all());
    }

    public function update(Request $request, string $key): JsonResponse
    {
        $request->validate([
            'value' => 'required|string',
        ]);

        Setting::set($key, $request->value);

        return response()->json(['message' => 'Setting updated']);
    }
}
