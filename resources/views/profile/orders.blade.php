@include('master.header')

@section('title','My Orders')

@section('content')

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

/* MAIN PAGE */
.orders-page{
    max-width:1200px;
    margin:30px auto;
    padding:0 20px;
    font-family:Inter,sans-serif;
}

/* TITLE */
.order-title{
    display:flex;
    align-items:center;
    gap:15px;
    font-size:48px;
    font-weight:700;
    margin-bottom:25px;
    color:#111;
}

.order-title a{
    color:#444;
    text-decoration:none;
}

/* FILTER */
.filter-box{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    margin-bottom:20px;
}

.filter-btn{
    border:1px solid #ddd;
    background:#fff;
    padding:10px 18px;
    border-radius:30px;
    cursor:pointer;
    font-size:15px;
}

.filter-btn:hover{
    background:#f5f5f5;
}

/* ORDERS GRID */
.orders-list{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));
    gap:20px;
}

/* ORDER CARD */
.profile-box{
    background:#fff;
    border-radius:14px;
    padding:18px 20px;
    box-shadow:0 4px 14px rgba(0,0,0,0.08);
    border:1px solid #eee;
    transition:0.2s;
}

.profile-box:hover{
    transform:translateY(-3px);
}

/* HEADER */
.order-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:10px;
}

.order-header h3{
    font-size:18px;
}

/* STATUS */
.status{
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

.status.pending{
    background:#fff3cd;
    color:#856404;
}

.status.delivered{
    background:#d4edda;
    color:#155724;
}

.status.cancelled{
    background:#f8d7da;
    color:#721c24;
}

/* BODY */
.order-body p{
    margin:6px 0;
    color:#555;
}

/* EMPTY STATE */
.empty-order{
    min-height:60vh;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
}

.empty-box{
    max-width:420px;
}

.empty-box i{
    font-size:70px;
    color:#1a9be6;
    margin-bottom:15px;
}

.empty-box h2{
    font-size:26px;
    margin-bottom:10px;
}

.empty-box p{
    color:#666;
    margin-bottom:20px;
}

.shop-btn{
    display:inline-block;
    padding:10px 18px;
    background:#000;
    color:#fff;
    border-radius:8px;
    text-decoration:none;
}

.shop-btn:hover{
    background:#333;
}

@media(max-width:768px){
    .order-title{
        font-size:28px;
    }
}

</style>

<div class="orders-page">

    <!-- TITLE -->
    <div class="order-title">
      <a href="{{ url('/profile') }}">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        My Orders
    </div>

    <!-- FILTERS -->
    <div class="filter-box">
        <button class="filter-btn"><i class="fa-solid fa-sliders"></i> All Filters</button>
        <button class="filter-btn"><i class="fa-solid fa-bolt"></i> Quick</button>
       <a href="{{ url('/') }}" class="filter-btn">
    Shop All
</a>
        <a href="{{ url('/my-orders?filter=7') }}" class="filter-btn">
    Last 7 days
</a>
       <a href="{{ url('/my-orders?filter=30') }}" class="filter-btn">
    Last 30 days
</a>
    </div>

    <!-- ORDERS -->
    @if($orders->count())

        <div class="orders-list">

            @foreach($orders as $order)

            <div class="profile-box">

                <div class="order-header">
                    <h3>Order #{{ $order->id }}</h3>

                    <span class="status {{ strtolower($order->order_status) }}">
                        {{ ucfirst($order->order_status) }}
                    </span>
                </div>

                <div class="order-body">
                    <p><i class="fa fa-calendar"></i> {{ $order->created_at->format('d M Y') }}</p>

                    <p>
                        <i class="fa fa-indian-rupee-sign"></i>
                        Total: ₹{{ $order->total_amount ?? 0 }}
                    </p>
                </div>

            </div>

            @endforeach

        </div>

    @else

        <!-- EMPTY STATE -->
        <div class="empty-order">

            <div class="empty-box">

                <i class="fa-solid fa-box-open"></i>

                <h2>You don't have any orders yet</h2>

                <p>
                    Looks like you haven't placed any orders.
                    Start exploring our collections and find something you love.
                </p>

                <a href="{{ url('/') }}" class="shop-btn">
                    Start Shopping
                </a>

            </div>

        </div>

    @endif

</div>
