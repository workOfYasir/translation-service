<?php

namespace App\Repositories;

use App\Models\Translation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

interface TranslationRepositoryInterface
{
    public function findById(int $id): ?Translation;
    
    public function create(array $data): Translation;
    
    public function update(Translation $translation, array $data): bool;
    
    public function search(array $filters, int $perPage = 15): LengthAwarePaginator;
    
    public function getExportData();
}
