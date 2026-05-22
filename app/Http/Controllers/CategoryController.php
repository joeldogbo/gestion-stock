<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // public function index()
    // {
    //     $categories = Category::withCount('equipements')->with('equipements')->get();
    //     return view('categories.index', compact('categories'));
    // }

    public function index()
    {
        $categories = Category::withCount('equipements')
            ->with('equipements')
            ->get();

        $equipements = Equipment::orderBy('name')->get();

        return view('categories.index', compact('categories', 'equipements'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'icon'        => 'required|string|max:10',
            'description' => 'nullable|string|max:255',
            'color'       => 'required|string|max:20',
        ]);
        $cat = Category::create($validated);
        return redirect()->route('categories.index')
            ->with('success', "Catégorie « {$cat->name} » créée.");
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'        => "required|string|max:100|unique:categories,name,{$category->id}",
            'icon'        => 'required|string|max:10',
            'description' => 'nullable|string|max:255',
            'color'       => 'required|string|max:20',
        ]);
        $category->update($validated);
        return redirect()->route('categories.index')
            ->with('success', "Catégorie « {$category->name} » mise à jour.");
    }

    public function destroy(Category $category)
    {
        if ($category->equipements()->exists()) {
            return back()->with('error', 'Impossible de supprimer une catégorie contenant des équipements.');
        }
        $name = $category->name;
        $category->delete();
        return redirect()->route('categories.index')
            ->with('success', "Catégorie « {$name} » supprimée.");
    }
}
