<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContentRequest;
use App\Services\ContentService;

class ContentController extends Controller
{
    public function store(
        StoreContentRequest $request,
        ContentService $service
    ) {
        $result = $service->create(
            $request->validated()
        );

        if (!$result['success']) {
            return response()->json([
                'message' => $result['message']
            ], 409);
        }

        return response()->json([
            'message' => 'Content created successfully.',
            'data' => $result['data']
        ], 201);
    }
}