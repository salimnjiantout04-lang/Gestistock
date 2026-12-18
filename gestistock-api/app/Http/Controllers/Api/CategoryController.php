<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json(Category::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => ['required','string','max:255', Rule::unique('categories','name')->where(fn ($query) => $query->where('tenant_id', $request->user()->tenant_id))],
            'description' => 'nullable|string',
        ]);

        $category = Category::create($request->only('name', 'description'));

        return response()->json($category, 201);
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'        => ['required','string','max:255', Rule::unique('categories','name')->ignore($category->id)->where(fn ($query) => $query->where('tenant_id', $request->user()->tenant_id))],
            'description' => 'nullable|string',
        ]);

        $category->update($request->only('name', 'description'));

        return response()->json($category);
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json(['message' => 'Catégorie supprimée']);
    }
}