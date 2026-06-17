<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $orders = Order::with('user')
        ->orderBy('id', 'desc')
        ->get();

    return view('orders.index', compact('orders'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
  public function show($id)
{
    $order = Order::with(['orderItems.product', 'user'])
        ->findOrFail($id);

    return view('orders.index', compact('order'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, $id)
{
    $order = Order::findOrFail($id);

    $order->order_status = $request->order_status;
    $order->save();

    return redirect()->back()->with('success', 'Order status updated');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

   public function myOrders()
{
    $orders = Order::where('user_id', auth()->user()->id)
                    ->latest()
                    ->get();

    return view('profile.orders', compact('orders'));
}   
}
