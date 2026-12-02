<?php

namespace App\Http\Controllers;
use App\Models\Catigore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class CatigoreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $categories = Catigore::with('products')->get();
        return view('catigores.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('catigores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['image'] = $request->file('image')->store('catigores', 'public');
        Catigore::create($validated);
        return redirect()->route('catigores.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Catigore::with('products.seller')->findOrFail($id);
        return view('catigores.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Catigore::findOrFail($id);

        return view('catigores.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Catigore::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $oldImage = $category->image;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('catigores', 'public');
        } else {
            unset($validated['image']);
        }

        $category->update($validated);

        if ($request->hasFile('image') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('catigores.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $category = Catigore::with('products')->findOrFail($id);

        $categoryImage = $category->image;
        $productImages = $category->products
            ->pluck('image')
            ->filter();

        $category->delete();

        foreach ($productImages as $productImage) {
            Storage::disk('public')->delete($productImage);
        }

        if ($categoryImage) {
            Storage::disk('public')->delete($categoryImage);
        }

        return redirect()->route('catigores.index');
    }
    
}
