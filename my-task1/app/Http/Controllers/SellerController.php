<?php

namespace App\Http\Controllers;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sellers = Seller::with('user')->get();
        return view('sellers.index', compact('sellers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        return view('sellers.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:sellers,user_id',
            'shop_name' => 'required|string|max:255',
            
        ]);

        Seller::create($validated);
        return redirect()->route('sellers.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $seller = Seller::with(['user', 'products.category'])->findOrFail($id);
         return view('sellers.show', compact('seller'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $seller = Seller::findOrFail($id);
        $users = User::all();
        return view('sellers.edit', compact('seller', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $seller = Seller::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:sellers,user_id,' . $seller->id,
            'shop_name' => 'required|string|max:255',
            
        ]);

        $seller->update($validated);
        return redirect()->route('sellers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $seller = Seller::findOrFail($id);
        $seller->delete();
        return redirect()->route('sellers.index');
    }
}
