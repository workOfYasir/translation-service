<?php

namespace App\Repositories;

use App\Models\Translation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TranslationRepository implements TranslationRepositoryInterface
{
    public function findById(int $id): ?Translation
    {
        return Translation::with(['language', 'tags'])->find($id);
    }

    public function create(array $data): Translation
    {
        return Translation::create($data);
    }

    public function update(Translation $translation, array $data): bool
    {
        return $translation->update($data);
    }

    public function search(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = Translation::with(['language', 'tags']);

        if (!empty($filters['key'])) {
            $query->where('key', 'like', '%' . $filters['key'] . '%');
        }

        if (!empty($filters['value'])) {
            $query->where('value', 'like', '%' . $filters['value'] . '%');
        }

        if (!empty($filters['locale'])) {
            $query->whereHas('language', function ($q) use ($filters) {
                $q->where('code', $filters['locale']);
            });
        }

        if (!empty($filters['tags'])) {
            $tags = is_array($filters['tags']) ? $filters['tags'] : explode(',', $filters['tags']);
            $query->whereHas('tags', function ($q) use ($tags) {
                $q->whereIn('name', $tags);
            });
        }

        return $query->paginate($perPage);
    }

    public function getExportData()
    {
        return DB::table('translations')
            ->join('languages', 'translations.language_id', '=', 'languages.id')
            ->select('languages.code', 'translations.key', 'translations.value')
            ->lazy(1000); // Process 1000 records at a time to keep memory low
    }
}
