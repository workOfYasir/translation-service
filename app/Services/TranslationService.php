<?php

namespace App\Services;

use App\DTOs\TranslationDTO;
use App\Models\Language;
use App\Models\Tag;
use App\Models\Translation;
use App\Repositories\TranslationRepositoryInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TranslationService
{
    public function __construct(
        protected TranslationRepositoryInterface $repository
    ) {}

    public function createTranslation(TranslationDTO $dto): Translation
    {
        return DB::transaction(function () use ($dto) {
            $language = Language::where('code', $dto->locale)->firstOrFail();

            $translationData = [
                'language_id' => $language->id,
                'key'         => $dto->key,
                'value'       => $dto->value,
            ];

            $translation = $this->repository->create($translationData);

            if (!empty($dto->tags)) {
                $this->syncTags($translation, $dto->tags);
            }

            $this->invalidateExportCache();

            return $translation->load(['language', 'tags']);
        });
    }

    public function updateTranslation(int $id, TranslationDTO $dto): Translation
    {
        return DB::transaction(function () use ($id, $dto) {
            $translation = $this->repository->findById($id);

            if (!$translation) {
                abort(404, 'Translation not found.');
            }

            $updateData = [];
            if ($dto->key !== null) {
                $updateData['key'] = $dto->key;
            }
            if ($dto->value !== null) {
                $updateData['value'] = $dto->value;
            }
            if ($dto->locale !== null) {
                $language = Language::where('code', $dto->locale)->firstOrFail();
                $updateData['language_id'] = $language->id;
            }

            if (!empty($updateData)) {
                $this->repository->update($translation, $updateData);
            }

            if ($dto->tags !== null) {
                $this->syncTags($translation, $dto->tags);
            }

            $this->invalidateExportCache();

            return $translation->refresh()->load(['language', 'tags']);
        });
    }

    protected function syncTags(Translation $translation, array $tagNames)
    {
        $tagIds = [];
        foreach ($tagNames as $name) {
            $tag = Tag::firstOrCreate(['name' => $name]);
            $tagIds[] = $tag->id;
        }

        $translation->tags()->sync($tagIds);
    }

    public function search(array $filters, int $perPage = 15)
    {
        return $this->repository->search($filters, $perPage);
    }

    public function getTranslation(int $id): ?Translation
    {
        return $this->repository->findById($id);
    }

    public function exportTranslations(): array
    {
        return Cache::remember('translations_export', 3600, function () {
            $records = $this->repository->getExportData();
            
            $export = [];
            foreach ($records as $record) {
                if (!isset($export[$record->code])) {
                    $export[$record->code] = [];
                }
                $export[$record->code][$record->key] = $record->value;
            }

            return $export;
        });
    }

    public function invalidateExportCache(): void
    {
        Cache::forget('translations_export');
    }
}
