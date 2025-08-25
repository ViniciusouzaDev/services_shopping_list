<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    public function __construct(private Category $category) {}

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->category->orderBy('name')->paginate($perPage);
    }

    public function all(): Collection
    {
        return $this->category->orderBy('name')->get();
    }

    public function store(array $data): Category
    {
        // Trata checkbox ausente
        if (!array_key_exists('is_active', $data)) {
            $data['is_active'] = true;
        }

        return $this->category->create($data);
    }

    public function find(int $id): Category
    {
        return $this->category->findOrFail($id);
    }

    public function update(int $id, array $data): Category
    {
        $cat = $this->find($id);

        if (!array_key_exists('is_active', $data)) {
            $data['is_active'] = $cat->is_active;
        }

        $cat->update($data);

        return $cat->refresh();
    }

    public function destroy(int $id): void
    {
        $this->find($id)->delete();
    }
}