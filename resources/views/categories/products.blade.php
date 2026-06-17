  @include('master.header')
<!-- ================= CONTENT ================= -->
<div class="container">

    <div class="title">
        {{ $category->name }} Products
    </div>

    <div class="grid">

    @forelse($category->products as $product)

        <div class="card">

            @php
                $img = $product->images->first();
            @endphp

            <img src="{{ asset('uploads/products/' . ($img->image ?? 'default.png')) }}">

            <h4>{{ $product->name }}</h4>

            <div class="price">
                ₹{{ $product->price }}
            </div>

            <a href="{{ route('products.show', $product->slug) }}" class="btn">
                View Product
            </a>

        </div>

    @empty
        <p>No products found in this category.</p>
    @endforelse

    </div>

</div>
  @include('master.footer')