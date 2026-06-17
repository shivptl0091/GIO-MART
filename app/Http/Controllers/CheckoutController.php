<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class CheckoutController extends Controller
{
    // ─── Razorpay API instance ───────────────────────────────────────────────
    private function razorpay(): Api
    {
        return new Api(
            config('razorpay.key_id'),
            config('razorpay.key_secret')
        );
    }

    // ─── 1. Show Checkout Page ───────────────────────────────────────────────
    public function index()
    {
        $cartItems = Cart::where('user_id', auth()->id())
            ->with('product')
            ->get();

        $grandTotal = 0;
        foreach ($cartItems as $item) {
            if ($item->product) {
                $grandTotal += $item->product->price * $item->qty;
            }
        }

        return view('checkout.index', compact('cartItems', 'grandTotal'));
    }

    // ─── 2. Create Razorpay Order (AJAX) ────────────────────────────────────
    public function createRazorpayOrder(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        try {
            $amountInPaise = (int) round($request->amount * 100);

            $order = $this->razorpay()->order->create([
                'receipt'         => 'order_' . uniqid(),
                'amount'          => $amountInPaise,
                'currency'        => 'INR',
                'payment_capture' => 1, // auto capture
            ]);

            return response()->json([
                'order_id' => $order->id,
                'amount'   => $order->amount,
                'currency' => $order->currency,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // ─── 3. Place Order (Form Submit after payment) ──────────────────────────
    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'full_name'      => 'required|string|max:100',
            'phone'          => 'required|digits:10',
            'email'          => 'required|email',
            'pincode'        => 'required|digits:6',
            'state'          => 'required|string',
            'city'           => 'required|string',
            'address'        => 'required|string|max:300',
            'payment_method' => 'required|in:razorpay,cod',
        ]);

        $paymentStatus = 'pending';
        $paymentId     = null;

        // ── Razorpay: verify signature ────────────────────────────────────────
        if ($validated['payment_method'] === 'razorpay') {

            $request->validate([
                'razorpay_payment_id' => 'required|string',
                'razorpay_order_id'   => 'required|string',
                'razorpay_signature'  => 'required|string',
            ]);

            try {
                $this->razorpay()->utility->verifyPaymentSignature([
                    'razorpay_order_id'   => $request->razorpay_order_id,
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature'  => $request->razorpay_signature,
                ]);

                $paymentStatus = 'paid';
                $paymentId     = $request->razorpay_payment_id;

            } catch (SignatureVerificationError $e) {
              return redirect()
    ->route('checkout.index')
    ->with('error', 'Payment verification failed. Please try again.');
            }
        }

        // ── COD: no verification needed ───────────────────────────────────────
        if ($validated['payment_method'] === 'cod') {
            $paymentStatus = 'cod';
        }

        // ── Save Order ────────────────────────────────────────────────────────
        $cartItems = Cart::where('user_id', auth()->id())
            ->with('product')
            ->get();

        $grandTotal = 0;
        foreach ($cartItems as $item) {
            if ($item->product) {
                $grandTotal += $item->product->price * $item->qty;
            }
        }

        $order = Order::create([
            'user_id'          => auth()->id(),
            'full_name'        => $validated['full_name'],
            'phone'            => $validated['phone'],
            'email'            => $validated['email'],
            'address'          => $validated['address'],
            'city'             => $validated['city'],
            'state'            => $validated['state'],
            'pincode'          => $validated['pincode'],
            'payment_method'   => $validated['payment_method'],
            'payment_status'   => $paymentStatus,
            'razorpay_payment_id' => $paymentId,
            'grand_total'      => $grandTotal,
        ]);

        // ── Save Order Items ──────────────────────────────────────────────────
        foreach ($cartItems as $item) {
            if ($item->product) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'qty'        => $item->qty,
                    'price'      => $item->product->price,
                ]);

                // ── REDUCE STOCK AFTER ORDER IS CREATED ────────────────────────
                $product = $item->product;
                if ($product->stock) {
                    $newQuantity = $product->stock->quantity - $item->qty;
                    $product->stock->update(['quantity' => max(0, $newQuantity)]);
                }
            }
        }

        // ── Clear Cart ────────────────────────────────────────────────────────
        Cart::where('user_id', auth()->id())->delete();

       return redirect('/')
    ->with('success', 'Order placed successfully! Order ID: #' . $order->id);
    }
}