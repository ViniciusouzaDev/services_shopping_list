<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\CategoryRequest;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(private CategoryService $categoryService)
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $categories = $this->categoryService->paginate(10);
        return view('app.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('app.categories.create');
    }

    public function store(CategoryRequest $request)
    {
        $data = $request->validated();
        $this->categoryService->store($data);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    public function edit(int $id)
    {
        $category = $this->categoryService->find($id);
        return view('app.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, int $id)
    {
        $data = $request->validated();
        $this->categoryService->update($id, $data);

        return redirect()
            ->route('categories.edit')
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    public function destroy(int $id)
    {
        $this->categoryService->destroy($id);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Categoria removida com sucesso!');
    }

}
