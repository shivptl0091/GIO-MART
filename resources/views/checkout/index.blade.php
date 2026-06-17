@include('master.header')

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

*{box-sizing:border-box;margin:0;padding:0;}

body{
    font-family:'Inter',sans-serif;
    background:#f5f6fa;
    color:#1a1a2e;
}

.checkout-wrapper{
    max-width:1160px;
    margin:36px auto;
    padding:0 20px 60px;
}

.page-heading{
    font-size:26px;
    font-weight:700;
    margin-bottom:28px;
    color:#0d0d0d;
    display:flex;
    align-items:center;
    gap:10px;
}

.page-heading span{
    font-size:14px;
    font-weight:500;
    color:#888;
    margin-top:4px;
}

.checkout-container{
    display:flex;
    gap:24px;
    align-items:flex-start;
}

.left-box{
    flex:2;
    display:flex;
    flex-direction:column;
    gap:20px;
}

.card{
    background:#fff;
    border-radius:16px;
    padding:28px;
    box-shadow:0 2px 12px rgba(0,0,0,0.06);
}

.card-title{
    font-size:17px;
    font-weight:700;
    color:#0d0d0d;
    margin-bottom:20px;
    padding-bottom:14px;
    border-bottom:1px solid #f0f0f0;
    display:flex;
    align-items:center;
    gap:8px;
}

.card-title svg{ color:#0c8f8f; }

.form-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px;
}

.form-group{
    display:flex;
    flex-direction:column;
    gap:6px;
}

.form-group.full{ grid-column:1/-1; }

.form-group label{
    font-size:13px;
    font-weight:600;
    color:#555;
    letter-spacing:.3px;
}

.form-control{
    width:100%;
    padding:13px 14px;
    border:1.5px solid #e4e4e4;
    border-radius:10px;
    font-size:15px;
    font-family:'Inter',sans-serif;
    color:#1a1a2e;
    background:#fafafa;
    transition:border-color .25s,box-shadow .25s;
}

.form-control::placeholder{ color:#bbb; }

.form-control:focus{
    outline:none;
    border-color:#0c8f8f;
    background:#fff;
    box-shadow:0 0 0 3px rgba(12,143,143,.1);
}

.form-control.error{
    border-color:#e53e3e;
    background:#fff8f8;
}

.error-msg{
    font-size:12px;
    color:#e53e3e;
    display:none;
}

.form-control.error + .error-msg{ display:block; }

/* ── PAYMENT OPTIONS ── */
.payment-options{
    display:flex;
    flex-direction:column;
    gap:12px;
}

.payment-option{
    border:1.5px solid #e4e4e4;
    border-radius:12px;
    padding:15px 18px;
    cursor:pointer;
    transition:border-color .2s,background .2s;
}

.payment-option:has(input:checked){
    border-color:#0c8f8f;
    background:#f0fafa;
}

.payment-option label{
    display:flex;
    align-items:center;
    gap:12px;
    cursor:pointer;
    font-size:15px;
    font-weight:500;
    color:#1a1a2e;
}

.payment-option input[type="radio"]{
    accent-color:#0c8f8f;
    width:18px;
    height:18px;
}

.pay-icon{
    width:32px;
    height:32px;
    border-radius:8px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
}

.pay-badge{
    margin-left:auto;
    font-size:11px;
    font-weight:600;
    color:#0c8f8f;
    background:#e6f7f7;
    padding:3px 8px;
    border-radius:6px;
}

/* Razorpay badge */
.razorpay-badge{
    margin-left:auto;
    display:flex;
    align-items:center;
    gap:5px;
    font-size:11px;
    font-weight:700;
    color:#072654;
    background:#e8f0fe;
    padding:3px 10px;
    border-radius:6px;
}

/* ── RIGHT BOX ── */
.right-box{
    flex:1;
    position:sticky;
    top:20px;
}

.summary-card{
    background:#fff;
    border-radius:16px;
    padding:24px;
    box-shadow:0 2px 12px rgba(0,0,0,0.06);
}

.summary-title{
    font-size:17px;
    font-weight:700;
    margin-bottom:18px;
    padding-bottom:14px;
    border-bottom:1px solid #f0f0f0;
    color:#0d0d0d;
}

.product-list{
    display:flex;
    flex-direction:column;
    margin-bottom:18px;
}

.product-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 0;
    border-bottom:1px dashed #f0f0f0;
}

.product-item:last-child{ border-bottom:none; }

.product-name{
    font-size:14px;
    font-weight:600;
    color:#1a1a2e;
    margin-bottom:3px;
    line-height:1.3;
    max-width:160px;
}

.product-qty{ font-size:12px; color:#999; }

.product-price{
    font-size:15px;
    font-weight:700;
    color:#1a1a2e;
    white-space:nowrap;
}

.summary-divider{
    border:none;
    border-top:1px solid #f0f0f0;
    margin:14px 0;
}

.summary-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:10px;
    font-size:14px;
    color:#666;
}

.summary-row.total-row{
    font-size:18px;
    font-weight:700;
    color:#0d0d0d;
    margin-top:14px;
    padding-top:14px;
    border-top:2px solid #0c8f8f;
    margin-bottom:0;
}

.summary-row.total-row span:last-child{ color:#0c8f8f; }

.savings-badge{
    background:#e6f7f7;
    color:#0c8f8f;
    font-size:12px;
    font-weight:600;
    padding:6px 12px;
    border-radius:8px;
    text-align:center;
    margin:14px 0;
}

.checkout-btn{
    width:100%;
    background:linear-gradient(135deg,#0c8f8f,#0a7a7a);
    color:#fff;
    border:none;
    padding:16px;
    border-radius:12px;
    font-size:17px;
    font-weight:700;
    font-family:'Inter',sans-serif;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    margin-top:18px;
    transition:transform .15s,box-shadow .15s;
    box-shadow:0 4px 16px rgba(12,143,143,.35);
}

.checkout-btn:hover{
    transform:translateY(-1px);
    box-shadow:0 6px 20px rgba(12,143,143,.45);
}

.checkout-btn:active{ transform:translateY(0); }

.checkout-btn:disabled{
    opacity:.6;
    cursor:not-allowed;
    transform:none;
}

.secure-note{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:5px;
    font-size:12px;
    color:#999;
    margin-top:12px;
}

.alert-success{
    background:#e6f7f0;
    color:#1a7a4a;
    border:1px solid #9ee8c6;
    border-radius:12px;
    padding:14px 18px;
    font-size:14px;
    font-weight:600;
    margin-bottom:20px;
    display:flex;
    align-items:center;
    gap:8px;
}

.alert-error{
    background:#fff0f0;
    color:#c53030;
    border:1px solid #feb2b2;
    border-radius:12px;
    padding:14px 18px;
    font-size:14px;
    font-weight:600;
    margin-bottom:20px;
    display:flex;
    align-items:center;
    gap:8px;
}

/* Spinner */
.spinner{
    width:18px;
    height:18px;
    border:2px solid rgba(255,255,255,.4);
    border-top-color:#fff;
    border-radius:50%;
    animation:spin .6s linear infinite;
    display:none;
}

@keyframes spin{ to{transform:rotate(360deg);} }

@media(max-width:900px){
    .checkout-container{ flex-direction:column; }
    .right-box{ position:static; width:100%; }
    .form-row{ grid-template-columns:1fr; }
    .form-group.full{ grid-column:auto; }
}

@media(max-width:500px){
    .page-heading{ font-size:22px; }
    .card{ padding:20px 16px; }
    .summary-card{ padding:18px 14px; }
}
</style>

<div class="checkout-wrapper">

    @if(session('success'))
        <div class="alert-success">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="page-heading">
        🛒 Checkout
        <span>/ Secure Payment</span>
    </div>

    {{-- Hidden form — only submits after Razorpay success --}}
    <form id="checkoutForm" action="{{ route('checkout.place') }}" method="POST" novalidate>
        @csrf

        {{-- Razorpay payment_id will be injected here by JS --}}
        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
        <input type="hidden" name="razorpay_order_id"   id="razorpay_order_id">
        <input type="hidden" name="razorpay_signature"  id="razorpay_signature">

        <div class="checkout-container">

            <!-- ─── LEFT PANEL ─── -->
            <div class="left-box">

                <!-- Delivery Address -->
                <div class="card">
                    <div class="card-title">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Delivery Address
                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label for="full_name">Full Name</label>
                            <input type="text" id="full_name" name="full_name"
                                class="form-control @error('full_name') error @enderror"
                                placeholder="Rahul Sharma"
                                value="{{ old('full_name') }}">
                            <span class="error-msg">Please enter your full name.</span>
                            @error('full_name')<span class="error-msg" style="display:block">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone"
                                class="form-control @error('phone') error @enderror"
                                placeholder="10-digit mobile" maxlength="10"
                                value="{{ old('phone') }}">
                            <span class="error-msg">Please enter a valid 10-digit phone number.</span>
                            @error('phone')<span class="error-msg" style="display:block">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email"
                                class="form-control @error('email') error @enderror"
                                placeholder="rahul@example.com"
                                value="{{ old('email', auth()->user()->email ?? '') }}">
                            <span class="error-msg">Please enter a valid email.</span>
                            @error('email')<span class="error-msg" style="display:block">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group full">
                            <label for="address">House / Flat / Street</label>
                            <input type="text" id="address" name="address"
                                class="form-control @error('address') error @enderror"
                                placeholder="House no., Building, Street, Area"
                                value="{{ old('address') }}">
                            <span class="error-msg">Please enter your address.</span>
                            @error('address')<span class="error-msg" style="display:block">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city"
                                class="form-control @error('city') error @enderror"
                                placeholder="Surat"
                                value="{{ old('city') }}">
                            <span class="error-msg">Please enter your city.</span>
                            @error('city')<span class="error-msg" style="display:block">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="state">State</label>
                            <select id="state" name="state" class="form-control @error('state') error @enderror">
                                <option value="">-- Select State --</option>
                                @foreach(['Gujarat','Maharashtra','Rajasthan','Delhi','Karnataka','Tamil Nadu','Uttar Pradesh','West Bengal','Telangana','Madhya Pradesh','Punjab','Haryana','Kerala','Bihar','Odisha'] as $s)
                                    <option value="{{ $s }}" {{ old('state')==$s?'selected':'' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                            <span class="error-msg">Please select your state.</span>
                            @error('state')<span class="error-msg" style="display:block">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="pincode">Pincode</label>
                            <input type="text" id="pincode" name="pincode"
                                class="form-control @error('pincode') error @enderror"
                                placeholder="395001" maxlength="6"
                                value="{{ old('pincode') }}">
                            <span class="error-msg">Please enter a valid 6-digit pincode.</span>
                            @error('pincode')<span class="error-msg" style="display:block">{{ $message }}</span>@enderror
                        </div>

                    </div>
                </div>

                <!-- Payment Method -->
                <div class="card">
                    <div class="card-title">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                        Payment Method
                    </div>

                    <div class="payment-options">

                        <div class="payment-option">
                            <label>
                                <input type="radio" name="payment_method" value="razorpay"
                                    {{ old('payment_method','razorpay')=='razorpay'?'checked':'' }}>
                                <span class="pay-icon">⚡</span>
                                Pay Online
                                <span class="razorpay-badge">
                                    <!-- Razorpay text logo -->
                                    <svg height="14" viewBox="0 0 100 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <text x="0" y="22" font-family="Arial" font-weight="bold" font-size="20" fill="#072654">Razorpay</text>
                                    </svg>
                                </span>
                            </label>
                        </div>

                        <div class="payment-option">
                            <label>
                                <input type="radio" name="payment_method" value="cod"
                                    {{ old('payment_method')=='cod'?'checked':'' }}>
                                <span class="pay-icon">💵</span>
                                Cash on Delivery
                                <span class="pay-badge">Popular</span>
                            </label>
                        </div>

                    </div>
                </div>

            </div>
            <!-- end left-box -->

            <!-- ─── RIGHT PANEL ─── -->
            <div class="right-box">
                <div class="summary-card">
                    <div class="summary-title">Order Summary</div>

                    <div class="product-list">
                        @foreach($cartItems as $item)
                            @if($item->product)
                            <div class="product-item">
                                <div>
                                    <div class="product-name">{{ $item->product->name }}</div>
                                    <div class="product-qty">Qty: {{ $item->qty }}</div>
                                </div>
                                <div class="product-price">₹{{ number_format($item->product->price * $item->qty, 2) }}</div>
                            </div>
                            @endif
                        @endforeach
                    </div>

                    <hr class="summary-divider">

                    <div class="summary-row">
                        <span>Items Total</span>
                        <span>₹{{ number_format($grandTotal, 2) }}</span>
                    </div>

                    <div class="summary-row">
                        <span>Delivery</span>
                        <span style="color:#0c8f8f;font-weight:600;">FREE</span>
                    </div>

                    <div class="savings-badge">
                        🎉 You save ₹{{ number_format($grandTotal * 0.05, 2) }} on this order!
                    </div>

                    <div class="summary-row total-row">
                        <span>Total</span>
                        <span>₹{{ number_format($grandTotal, 2) }}</span>
                    </div>

                    <button type="button" id="placeOrderBtn" class="checkout-btn">
                        <span id="btnText">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Place Order
                        </span>
                        <div class="spinner" id="btnSpinner"></div>
                    </button>

                    <div class="secure-note">
                        🔒 100% Secure & Encrypted Checkout
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

{{-- Razorpay JS SDK --}}
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
const btn      = document.getElementById('placeOrderBtn');
const btnText  = document.getElementById('btnText');
const spinner  = document.getElementById('btnSpinner');

// ── Validate all address fields ──
function validateForm() {
    let valid = true;

    document.querySelectorAll('.form-control').forEach(function(input) {
        const val          = input.value.trim();
        const isEmpty      = val === '';
        const phoneInvalid = input.id === 'phone'   && val !== '' && !/^\d{10}$/.test(val);
        const pinInvalid   = input.id === 'pincode' && val !== '' && !/^\d{6}$/.test(val);
        const emailInvalid = input.id === 'email'   && val !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);

        if (isEmpty || phoneInvalid || pinInvalid || emailInvalid) {
            input.classList.add('error');
            const msg = input.nextElementSibling;
            if (msg && msg.classList.contains('error-msg')) msg.style.display = 'block';
            valid = false;
        } else {
            input.classList.remove('error');
            const msg = input.nextElementSibling;
            if (msg && msg.classList.contains('error-msg')) msg.style.display = 'none';
        }
    });

    const paymentSelected = document.querySelector('input[name="payment_method"]:checked');
    if (!paymentSelected) {
        alert('Please select a payment method.');
        valid = false;
    }

    return valid;
}

// ── Live validation ──
document.querySelectorAll('.form-control').forEach(function(input) {
    input.addEventListener('input', function() {
        if (this.value.trim() !== '') {
            this.classList.remove('error');
            const msg = this.nextElementSibling;
            if (msg && msg.classList.contains('error-msg')) msg.style.display = 'none';
        }
    });
});

// ── Main button click ──
btn.addEventListener('click', function() {
    if (!validateForm()) {
        const firstError = document.querySelector('.form-control.error');
        if (firstError) { firstError.scrollIntoView({behavior:'smooth',block:'center'}); firstError.focus(); }
        return;
    }

    const method = document.querySelector('input[name="payment_method"]:checked').value;

    // ── COD: submit form directly ──
    if (method === 'cod') {
        document.getElementById('checkoutForm').submit();
        return;
    }

    // ── Razorpay: open payment popup ──
    setLoading(true);

    // Step 1: Create Razorpay order from server
    fetch('{{ route("checkout.razorpay.order") }}', {
        method : 'POST',
        headers: {
            'Content-Type'    : 'application/json',
            'X-CSRF-TOKEN'    : '{{ csrf_token() }}',
            'Accept'          : 'application/json',
        },
        body: JSON.stringify({ amount: {{ $grandTotal }} })
    })
    .then(r => r.json())
    .then(data => {
        if (!data.order_id) { alert('Could not initiate payment. Please try again.'); setLoading(false); return; }

        // Step 2: Open Razorpay checkout
        const options = {
            key               : '{{ config("razorpay.key_id") }}',
            amount            : data.amount,          // in paise from server
            currency          : 'INR',
            name              : '{{ config("app.name") }}',
            description       : 'Order Payment',
            order_id          : data.order_id,
            prefill: {
                name   : document.getElementById('full_name').value,
                email  : document.getElementById('email').value,
                contact: document.getElementById('phone').value,
            },
            theme : { color: '#0c8f8f' },

            // Step 3: On success → inject ids and submit hidden form
            handler: function(response) {
                document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                document.getElementById('razorpay_order_id').value   = response.razorpay_order_id;
                document.getElementById('razorpay_signature').value  = response.razorpay_signature;
                document.getElementById('checkoutForm').submit();
            },

            modal: {
                ondismiss: function() { setLoading(false); }
            }
        };

        new Razorpay(options).open();
    })
    .catch(() => { alert('Network error. Please try again.'); setLoading(false); });
});

function setLoading(on) {
    btn.disabled        = on;
    btnText.style.display  = on ? 'none'  : 'flex';
    spinner.style.display  = on ? 'block' : 'none';
}
</script>

@include('master.footer')