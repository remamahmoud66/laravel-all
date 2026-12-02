<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Orderitem;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderitemController extends Controller
{
    
    public function index()
    {
        $orderItems = Orderitem::with(['order.user', 'product'])->get();
        return view('orderitems.index', compact('orderItems'));
    }

    
    public function create()
    {
        $orders = Order::with('user')->get();
        $products = Product::all();
        return view('orderitems.create', compact('orders', 'products'));
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        Orderitem::create($validated);
        return redirect()->route('orderitems.index');
    }

    
    public function show(string $id)
    {
        $orderItem = Orderitem::with(['order.user', 'product'])->findOrFail($id);
        return view('orderitems.show', compact('orderItem'));
    }

    
    public function edit(string $id)
    {
        $orderItem = Orderitem::findOrFail($id);
        $orders = Order::with('user')->get();
        $products = Product::all();
        return view('orderitems.edit', compact('orderItem', 'orders', 'products'));
    }

   
    public function update(Request $request, string $id)
    {
        $orderItem = Orderitem::findOrFail($id);

        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $orderItem->update($validated);
        return redirect()->route('orderitems.index');
    }

    
    public function destroy(string $id)
    {
        $orderItem = Orderitem::findOrFail($id);
        $orderItem->delete();
        return redirect()->route('orderitems.index');
    }
}
