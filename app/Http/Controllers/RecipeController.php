<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecipeController extends Controller
{
    // Show all recipes for the logged-in user
    public function index()
    {
        $recipes = Recipe::where('user_id', Auth::id())
                         ->latest()
                         ->get();

        return view('recipes.index', compact('recipes'));
    }

    // Search recipes by title or description
    public function search(Request $request)
    {
        $query = $request->query('query');

        $recipes = Recipe::where('user_id', Auth::id())
            ->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->latest()
            ->get();

        return view('recipes.index', compact('recipes'));
    }

    // Update a recipe
    public function update(Request $request, $id)
    {
        $recipe = Recipe::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $recipe->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('recipes.index')->with('success', 'Recipe updated successfully.');
    }

    // Delete a recipe
    public function delete($id)
    {
        $recipe = Recipe::where('user_id', Auth::id())->findOrFail($id);
        $recipe->delete();

        return redirect()->route('recipes.index')->with('success', 'Recipe deleted successfully.');
    }
}
