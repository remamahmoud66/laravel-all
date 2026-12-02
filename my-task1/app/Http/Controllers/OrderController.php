<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    
    public function index()
    {
        $orders = Order::with(['user', 'orderitems.product'])->get();

        foreach ($orders as $order) {
            $order->total_amount = $order->orderitems->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });
        }

        return view('orders.index', compact('orders'));
    }

    
    public function create()
    {
        $users = User::all();

        return view('orders.create', compact('users'));
    }

   
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $order = Order::create($validated);

        return redirect()->route('orders.show', $order->id);
    }

 
    public function show(string $id)
    {
        $order = Order::with(['user', 'orderitems.product'])->findOrFail($id);

        $order->total_amount = $order->orderitems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return view('orders.show', compact('order'));
    }

    
    public function edit(string $id)
    {
        $order = Order::findOrFail($id);
        $users = User::all();

        return view('orders.edit', compact('order', 'users'));
    }

   
    public function update(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $order->update($validated);

        return redirect()->route('orders.show', $order->id);
    }

   
    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('orders.index');
    }
}