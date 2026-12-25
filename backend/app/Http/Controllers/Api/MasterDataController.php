<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Http\JsonResponse;

class MasterDataController extends Controller
{
    public function locations(): JsonResponse
    {
        $locations = Location::where('is_active', true)
            ->orderBy('building')
            ->orderBy('room_name')
            ->get();

        return response()->json([
            'data' => $locations,
        ]);
    }

    public function categories(): JsonResponse
    {
        $categories = Category::orderBy('name')->get();

        return response()->json([
            'data' => $categories,
        ]);
    }
}
