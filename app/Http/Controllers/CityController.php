<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\CityNotFoundException;
use App\Http\Requests\CityRequest;
use App\Services\CityService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class CityController extends Controller
{
    public function index(CityService $cityService): JsonResponse
    {
        return response()->json([
            'data' => $cityService->all(),
        ]);
    }

    public function store(CityRequest $request, CityService $cityService): JsonResponse
    {
        $city = $cityService->create($request->validated());

        return response()->json([
            'data' => $city,
        ], Response::HTTP_CREATED);
    }

    public function show(int $city, CityService $cityService): JsonResponse
    {
        try {
            $cityData = $cityService->find($city);
        } catch (CityNotFoundException $exception) {
            return $this->notFoundResponse($exception);
        }

        return response()->json([
            'data' => $cityData,
        ]);
    }

    public function update(CityRequest $request, int $city, CityService $cityService): JsonResponse
    {
        try {
            $cityData = $cityService->update($city, $request->validated());
        } catch (CityNotFoundException $exception) {
            return $this->notFoundResponse($exception);
        }

        return response()->json([
            'data' => $cityData,
        ]);
    }

    public function destroy(int $city, CityService $cityService): JsonResponse
    {
        try {
            $cityService->delete($city);
        } catch (CityNotFoundException $exception) {
            return $this->notFoundResponse($exception);
        }

        return response()->json([], Response::HTTP_NO_CONTENT);
    }

    private function notFoundResponse(CityNotFoundException $exception): JsonResponse
    {
        return response()->json([
            'error' => $exception->getMessage(),
        ], Response::HTTP_NOT_FOUND);
    }
}
