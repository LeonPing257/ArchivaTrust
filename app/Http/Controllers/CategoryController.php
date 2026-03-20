<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CategoryController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::where('is_active', true)
                             ->where('parent_id', null)
                             ->with('children')
                             ->orderBy('order')
                             ->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Category::class);

        $categories = Category::where('is_active', true)->get();

        return view('categories.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        Category::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'parent_id' => $request->input('parent_id'),
        ]);

        return redirect()->route('categories.index')
                       ->with('success', 'Catégorie créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $this->authorize('view', $category);

        $documents = $category->documents()
                             ->where('is_archived', false)
                             ->paginate(12);

        return view('categories.show', compact('category', 'documents'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $this->authorize('update', $category);

        $categories = Category::where('is_active', true)
                             ->where('id', '!=', $category->id)
                             ->get();

        return view('categories.edit', compact('category', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $this->authorize('update', $category);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'parent_id' => 'nullable|integer|exists:categories,id',
            'is_active' => 'nullable|boolean',
        ]);

        $category->update($validated);

        return redirect()->route('categories.show', $category)
                       ->with('success', 'Catégorie mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);

        // Vérifier si la catégorie contient des documents
        if ($category->documents()->exists()) {
            return back()->with('error', 'Impossible de supprimer une catégorie contenant des documents.');
        }

        // Vérifier si la catégorie a des sous-catégories
        if ($category->children()->exists()) {
            return back()->with('error', 'Impossible de supprimer une catégorie contenant des sous-catégories.');
        }

        $category->delete();

        return redirect()->route('categories.index')
                       ->with('success', 'Catégorie supprimée avec succès.');
    }
}
