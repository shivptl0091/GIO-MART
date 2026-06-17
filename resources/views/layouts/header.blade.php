<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body{
            background:#f4f6f9;
        }

        .sidebar{
            width:250px;
            height:100vh;
            position:fixed;
            top:0;
            left:0;
            background:black;
            padding-top:20px;
        }

        .sidebar a{
            display:block;
            padding:12px 20px;
            color:#fff;
            text-decoration:none;
            font-size:15px;
        }

        .sidebar a:hover{
            background:#1f2937;
        }

        .main{
            margin-left:250px;
        }

        .topbar{
            background:#fff;
            padding:10px 20px;
            box-shadow:0 2px 10px rgba(0,0,0,0.05);
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h4 class="text-white text-center mb-4">Jio Mart</h4>

    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('categories.index') }}">Categories</a>
    <a href="{{ route('brands.index') }}">Brands</a>
    <a href="{{ route('products.index') }}">Products</a>
    <a href="{{ route('users.index') }}">User Data</a>
    <a href="{{ route('orders.index') }}">Orders</a>
    <a href="{{ route('stock.index') }}">Stock</a>
   <a href="{{ route('home') }}">JIO MART</a>
<hr class="text-white">

@auth
    <div class="px-3 text-white mb-2">
        👤 {{ auth()->user()->name }}
    </div>

    <form method="POST" action="{{ route('logout') }}" class="px-3">
        @csrf
        <button class="btn btn-danger btn-sm w-100">
            Logout
        </button>
    </form>
@endauth

@guest
    <div class="px-3">
        <a href="{{ route('login') }}" class="btn btn-primary btn-sm w-100">
            Login
        </a>
    </div>
@endguest

</div>

<!-- MAIN AREA -->
<div class="main p-3 bg-white ">

    <!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between align-items-center">

        <h5 class="mb-0">@yield('title')</h5>
    </div>

    <!-- CONTENT -->
    <div class="p-4">
        @yield('content')
    </div>

</div>

@yield('scripts')
</body>
</html>