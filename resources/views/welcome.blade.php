  @include('master.header')
<!-- ══ PAGE ══ -->
<div class="page">

  <!-- BANNER CAROUSEL -->
  <div class="banner-row" style="margin-bottom:20px">
    <!-- Banner 1 -->
    <div class="banner-card blue-banner">
      <div class="deal-circle">
        <div class="d1">DEALS</div>
        <div class="d2">OF THE</div>
        <div class="d3">DAY</div>
        <div class="d4">FLAT 50% OFF</div>
      </div>
      <div class="banner-sub">
        <div class="banner-sub-items">
          <div class="banner-sub-item">Darshana Puja Oil ₹29</div>
          <div class="banner-sub-item">Knife ₹1.65</div>
          <div class="banner-sub-item">Cotton Buds</div>
        </div>
      </div>
    </div>
    <!-- Banner 2 -->
    <div class="banner-card clean-banner">
      <span class="cb-tag">UP TO 50% OFF</span>
      <h3>Clean Sweep Deals</h3>
      <p>Spotless Homes. Spot-On Savings.</p>
      <button class="shop-btn">Shop now</button>
      <div class="bottle-emoji">🧴</div>
    </div>
    <!-- Banner 3 -->
    <div class="banner-card mccain-banner">
      <div class="brand">McCain</div>
      <h3>Crispy samosa with cheesy goodness</h3>
      <div class="price-tag"><span>@</span>99</div>
      <div class="food-emoji">🥟</div>
    </div>
  </div>
{{-- _____________________________________________________________ --}}
  <!-- BREADS & BAKERY -->
 @foreach($categories as $category)

@if($category->products->count() > 0)

<div class="section">
    <div class="sec-head">
        <div class="sec-title">{{ $category->name }}</div>
        <div class="view-all">View all</div>
    </div>

    <div class="shelf-wrap">

        <div class="shelf-arrow left"
             onclick="scrollShelf('shelf{{ $category->id }}',-1)">
            ‹
        </div>

        <div class="shelf" id="shelf{{ $category->id }}">

            @foreach($category->products as $product)
           
            <div class="pcard">
                <div class="pcard-img-wrap">

                @php
    $img = $product->images->first();
@endphp

<img src="{{ asset('uploads/products/' . ($img->image ?? 'default.png')) }}"
     alt="{{ $product->name }}">

                    <div class="pcard-wish">♡</div>

                  <form action="{{ route('cart.add', $product->id) }}"
      method="POST">
    @csrf

    {{-- <button type="submit" class="pcard-add">
        Add
    </button> --}}
</form>

                    @if($product->weight)
                        <div class="pcard-qty">
                            {{ $product->weight }}
                        </div>
                    @endif

                </div>

                <div class="pcard-body">
 <a href="{{ route('products.show', $product->slug) }}">
                    <div class="pcard-name">
                        {{ $product->name }}
                    </div>

                    <div class="pcard-price-row">
                        <span class="pnow">
                            ₹{{ $product->price }}
                        </span>

                        @if($product->sale_price)
                            <span class="pmrp">
                                ₹{{ $product->sale_price }}
                            </span>
                        @endif
                    </div>

                    <div class="pquick">Quick</div>

                </div>
            </div>
</a>
            @endforeach

        </div>

        <div class="shelf-arrow right"
             onclick="scrollShelf('shelf{{ $category->id }}',1)">
            ›
        </div>

    </div>
</div>

@endif

@endforeach
{{-- ___________________________________________________________________ --}}
  <!-- PROMO TRIO BANNERS -->
  <div class="promo-trio" style="margin-bottom:24px">
    <div class="ptile ptile-nuts">
      <div class="ptag">Exclusive</div>
      <h3>Upto 70% off</h3>
      <p>Super Healthy, Super Savings<br/>Almonds | Cashews | Raisins &amp; more</p>
      <button class="pbtn">Shop now</button>
      <div class="ptile-emoji">🥜</div>
    </div>
    <div class="ptile ptile-sports">
      <div class="ptag">Football Fever</div>
      <h3>Upto 70% off</h3>
      <p>Big Goals. Bigger Savings.<br/>4K QLED TVs &amp; more</p>
      <button class="pbtn">Shop now</button>
      <div class="ptile-emoji">⚽</div>
    </div>
    <div class="ptile ptile-kitchen">
      <div class="ptag">Best Deals</div>
      <h3>Upto 80% off</h3>
      <p>Best Deals on Kitchen &amp; Dining<br/>Cookers, Bottles &amp; more</p>
      <button class="pbtn">Shop now</button>
      <div class="ptile-emoji">🍳</div>
    </div>
  </div>
{{-- ___________________________________________________________________________ --}}
  <!-- CHOCOLATES & CANDIES -->
 @foreach($categories as $category)

@if($category->products->count() > 0)

<div class="section">
    <div class="sec-head">
        <div class="sec-title">{{ $category->name }}</div>
        <div class="view-all">View all</div>
    </div>

    <div class="shelf-wrap">

        <div class="shelf-arrow left"
             onclick="scrollShelf('shelf{{ $category->id }}',-1)">
            ‹
        </div>

        <div class="shelf" id="shelf{{ $category->id }}">

            @foreach($category->products as $product)
           
            <div class="pcard">
                <div class="pcard-img-wrap">

                @php
    $img = $product->images->first();
@endphp

<img src="{{ asset('uploads/products/' . ($img->image ?? 'default.png')) }}"
     alt="{{ $product->name }}">

                    <div class="pcard-wish">♡</div>

                    {{-- <button class="pcard-add"
                            onclick="addCart(this)">
                        Add
                    </button> --}}

                    @if($product->weight)
                        <div class="pcard-qty">
                            {{ $product->weight }}
                        </div>
                    @endif

                </div>

                <div class="pcard-body">
                <a href="{{ route('products.show', $product->slug) }}">
                    <div class="pcard-name">
                        {{ $product->name }}
                    </div>

                    <div class="pcard-price-row">
                        <span class="pnow">
                            ₹{{ $product->price }}
                        </span>

                        @if($product->sale_price)
                            <span class="pmrp">
                                ₹{{ $product->sale_price }}
                            </span>
                        @endif
                    </div>

                    <div class="pquick">Quick</div>

                </div>
            </div>
</a>
            @endforeach

        </div>

        <div class="shelf-arrow right"
             onclick="scrollShelf('shelf{{ $category->id }}',1)">
            ›
        </div>

    </div>
</div>

@endif

@endforeach


{{-- __________________________________________________________________________________ --}}
<div class="section" style="background:linear-gradient(135deg,#fff0f8,#fce4f8)">

    <div class="sec-head">
        <div class="sec-title">🛍️ Categories</div>
        <div class="view-all">Explore All</div>
    </div>

    <div class="smart-grid">

        @foreach($categories as $category)

            @php
                $image = $category->image
                    ? asset('uploads/categories/'.$category->image)
                    : 'https://placehold.co/100x80?text='.$category->name;
            @endphp

            <a href="{{ route('category.products', $category->slug) }}" class="smart-tile">

                <img src="{{ $image }}" alt="{{ $category->name }}">

                <div class="st-name">
                    {{ $category->name }}
                </div>

            </a>

        @endforeach

    </div>

</div>
{{-- _________________________________________________________________________ --}}
  <!-- GROCERY STAPLES GRID -->
   @foreach($categories as $category)

@if($category->products->count() > 0)
{{-- <a href="{{ route('category.products', $category->id) }}" class="smart-tile"> --}}
<div class="section">
    <div class="sec-head">
        <div class="sec-title">{{ $category->name }}</div>
        <div class="view-all">View all</div>
    </div>

    <div class="shelf-wrap">

        <div class="shelf-arrow left"
             onclick="scrollShelf('shelf{{ $category->id }}',-1)">
            ‹
        </div>

        <div class="shelf" id="shelf{{ $category->id }}">

            @foreach($category->products as $product)
           
            <div class="pcard">
                <div class="pcard-img-wrap">

                @php
    $img = $product->images->first();
@endphp

<img src="{{ asset('uploads/products/' . ($img->image ?? 'default.png')) }}"
     alt="{{ $product->name }}">

                    <div class="pcard-wish">♡</div>

                    {{-- <button class="pcard-add"
                            onclick="addCart(this)">
                        Add
                    </button> --}}

                    @if($product->weight)
                        <div class="pcard-qty">
                            {{ $product->weight }}
                        </div>
                    @endif

                </div>

                <div class="pcard-body">
                     <a href="{{ route('products.show', $product->slug) }}">
                    <div class="pcard-name">
                        {{ $product->name }}
                    </div>

                    <div class="pcard-price-row">
                        <span class="pnow">
                            ₹{{ $product->price }}
                        </span>

                        @if($product->sale_price)
                            <span class="pmrp">
                                ₹{{ $product->sale_price }}
                            </span>
                        @endif
                    </div>

                    <div class="pquick">Quick</div>

                </div>
            </div>
</a>
            @endforeach

        </div>

        <div class="shelf-arrow right"
             onclick="scrollShelf('shelf{{ $category->id }}',1)">
            ›
        </div>

    </div>
</div>

@endif

@endforeach
{{-- ______________________________________________________________________________ --}}
  @include('master.footer')