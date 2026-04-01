<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchTranslationRequest;
use App\Http\Requests\StoreTranslationRequest;
use App\Http\Requests\UpdateTranslationRequest;
use App\DTOs\TranslationDTO;
use App\Services\TranslationService;
use Illuminate\Http\JsonResponse;

class TranslationController extends Controller
{
    public function __construct(
        protected TranslationService $service
    ) {}

    public function index(SearchTranslationRequest $request): JsonResponse
    {
        $perPage = $request->input('per_page', 15);
        $translations = $this->service->search($request->validated(), $perPage);

        return response()->json([
            'success' => true,
            'data'    => $translations,
        ]);
    }

    public function store(StoreTranslationRequest $request): JsonResponse
    {
        $dto = TranslationDTO::fromRequest($request);
        $translation = $this->service->createTranslation($dto);

        return response()->json([
            'success' => true,
            'data'    => $translation,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $translation = $this->service->getTranslation($id);

        if (!$translation) {
            return response()->json([
                'success' => false,
                'message' => 'Translation not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $translation,
        ]);
    }

    public function update(UpdateTranslationRequest $request, int $id): JsonResponse
    {
        $dto = TranslationDTO::fromRequest($request);
        $translation = $this->service->updateTranslation($id, $dto);

        return response()->json([
            'success' => true,
            'data'    => $translation,
        ]);
    }

    public function export(): JsonResponse
    {
        $data = $this->service->exportTranslations();

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }
}
