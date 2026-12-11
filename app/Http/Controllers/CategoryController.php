<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use App\Services\SalleService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected $categoryService;
    protected $salleService;

    public function __construct(CategoryService $categoryService, SalleService $salleService)
    {
        $this->categoryService = $categoryService;
        $this->salleService = $salleService;
    }

    public function index()
    {
        $categories = $this->categoryService->getAll();

        return view('category.index', compact('categories'));
    }

    public function create()
    {
        return view('category.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

        $this->categoryService->create($data);

        return redirect()
            ->route('category.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    public function show($id)
    {
        $category = $this->categoryService->getById($id);
        $salles = $this->salleService->getByCategoryId($category->id);

        return view('category.show', compact('category', 'salles'));
    }

    public function edit($id)
    {
        $category = $this->categoryService->getById($id);

        return view('category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

        $this->categoryService->update($id, $data);

        return redirect()
            ->route('category.index')
            ->with('success', 'Catégorie mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $this->categoryService->delete($id);

        return redirect()
            ->route('category.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }
}