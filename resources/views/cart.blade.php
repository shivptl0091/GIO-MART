@include('master.header')

<style>
.page {
    background: #f4f6f8;
    padding: 20px 0;
}

.cart-container {
    display: flex;
    gap: 20px;
    align-items: flex-start;
}

/* LEFT CART */
.cart-left {
    flex: 2;
}

.cart-title {
    font-size: 22px;
    font-weight: 800;
    margin-bottom: 15px;
}

/* CART ITEM */
.cart-item {
    background: #fff;
    border-radius: 12px;
    padding: 15px;
    display: flex;
    gap: 15px;
    align-items: center;
    margin-bottom: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.cart-img {
    width: 90px;
    height: 90px;
    border-radius: 10px;
    background: #f8f8f8;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cart-img img {
    width: 80px;
    height: 80px;
    object-fit: contain;
}

.cart-info {
    flex: 1;
}

.product-name {
    font-size: 15px;
    font-weight: 600;
    color: #222;
}

.product-price {
    font-size: 13px;
    color: #777;
    margin-top: 4px;
}

.product-total {
    font-size: 17px;
    font-weight: 800;
    color: #19a0a0;
    margin-top: 6px;
}

/* QTY BUTTON */
.qty-box {
    display: flex;
    align-items: center;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
}

.qty-box button {
    border: none;
    background: #f5f5f5;
    padding: 6px 10px;
    cursor: pointer;
    font-size: 16px;
}

.qty-box input {
    width: 35px;
    text-align: center;
    border: none;
}

/* REMOVE */
.remove-btn {
    background: transparent;
    border: 1px solid #eee;
    padding: 8px 12px;
    border-radius: 8px;
    cursor: pointer;
    color: #e31e24;
    font-weight: 600;
}

.remove-btn:hover {
    background: #fff5f5;
}

/* RIGHT SUMMARY */
.cart-right {
    flex: 1;
    position: sticky;
    top: 20px;
}

.summary-box {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.summary-title {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 15px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-size: 14px;
}

.total-row {
    font-size: 18px;
    font-weight: 800;
    border-top: 1px solid #eee;
    padding-top: 12px;
    margin-top: 12px;
}

.checkout-btn {
    width: 100%;
    padding: 14px;
    background: #19a0a0;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    margin-top: 15px;
}

.checkout-btn:hover {
    background: #157f7f;
}

.continue {
    display: block;
    text-align: center;
    margin-top: 10px;
    color: #19a0a0;
    font-weight: 600;
    font-size: 13px;
    text-decoration: none;
}

/* EMPTY */
.empty {
    text-align: center;
    padding: 60px;
    background: #fff;
    border-radius: 12px;
}
</style>

<div class="page">
<div class="container cart-container">

    {{-- LEFT --}}
    <div class="cart-left">

        <div class="cart-title">
            🛒 My Cart ({{ count($cartItems) }} items)
        </div>

        @php $grandTotal = 0; @endphp

        @forelse($cartItems as $item)
            @php
                $product = $item->product;
                $price = $product?->price ?? 0;
                $total = $price * $item->qty;
                $grandTotal += $total;
                $image = $product?->images->first()?->image ?? null;
            @endphp

            <div class="cart-item" id="cart-item-{{ $item->product_id }}">

                <div class="cart-img">
                    @if(!empty($image))
                        <img src="{{ asset('uploads/products/'.$image) }}">
                    @else
                        📦
                    @endif
                </div>

                <div class="cart-info">
                    <div class="product-name">{{ $product?->name ?? 'Product unavailable' }}</div>
                    <div class="product-price">
                        ₹{{ $price }} × {{ $item->qty }}
                    </div>
                    <div class="product-total">
                        ₹{{ $total }}
                    </div>
                </div>

               <div class="qty-box">

    <button onclick="updateQty({{ $item->product_id }}, 'decrease')">-</button>

    <input type="text"
           id="qty-{{ $item->product_id }}"
           value="{{ $item->qty }}"
           readonly>

   <button onclick="updateQty({{ $item->product_id }}, 'increase', {{ $item->product->stockQuantity() ?? 0 }})">
        +
    </button>

</div>

                <button class="remove-btn"
                        onclick="removeFromCart({{ $item->product_id }})">
                    Remove
                </button>

            </div>

        @empty
            <div class="empty">
                <h3>Your cart is empty 🛒</h3>
                <a href="{{ url('/') }}">Start Shopping</a>
            </div>
        @endforelse

    </div>

    {{-- RIGHT --}}
    @if(count($cartItems) > 0)
    <div class="cart-right">

        <div class="summary-box">

            <div class="summary-title">Order Summary</div>

            <div class="summary-row">
                <span>Subtotal</span>
                <span>₹{{ $grandTotal }}</span>
            </div>

            <div class="summary-row">
                <span>Delivery</span>
                <span style="color:green;">FREE</span>
            </div>

            <div class="summary-row total-row">
                <span>Total</span>
                <span>₹{{ $grandTotal }}</span>
            </div>

           <button
    type="button"
    class="checkout-btn"
    onclick="window.location='{{ route('checkout.index') }}'">

    Payment Page →

</button>

            <a class="continue" href="{{ url('/') }}">
                ← Continue Shopping
            </a>

        </div>

    </div>
    @endif

</div>
</div>
<script>
// ==========================
// ✅ QUANTITY UPDATE (WITH STOCK CHECK)
// ==========================
function updateQty(id, action, stock = 0) {

    let input = document.getElementById('qty-' + id);
    let currentQty = parseInt(input.value);

    // 🔴 STOCK CHECK
    if (action === 'increase' && currentQty >= stock) {
      Swal.fire({
    icon: 'error',
    title: 'Out of Stock',
    text: 'The item is out of stock',
    confirmButtonColor: '#19a0a0'
});
        return;
    }

    // 🔴 MIN QTY CHECK
    if (action === 'decrease' && currentQty <= 1) {
        return;
    }

    fetch(`/cart/update-qty/${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ action })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            input.value = data.qty;
            location.reload();
        }
    })
    .catch(() => {
        alert("Something went wrong");
    });
}


// ==========================
// 🗑 REMOVE FROM CART
// ==========================
function removeFromCart(id) {

    fetch(`/cart/remove/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.getElementById('cart-item-' + id).remove();
            location.reload();
        } else {
            alert(" Remove failed");
        }
    })
    .catch(() => {
        alert(" Error removing item");
    });
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@include('master.footer')