@include('master.header')

<!-- ══ BREADCRUMB ══ -->
<div class="breadcrumb">
  <a href="{{ url('/') }}">Home</a>
  <span class="sep">›</span>
  <a href="{{ url('/') }}">All Categories</a>
  <span class="sep">›</span>
  <span style="color:#1c1c1c;">{{ $product->name }}</span>
</div>

<!-- ══ PRODUCT PAGE ══ -->
<div class="page">
 <div class="product-layout">

  {{-- LEFT: thumb + image sathe sticky --}}
  <div class="img-sticky-wrap">

    <!-- THUMBNAIL SIDEBAR -->
    <div class="thumb-col" id="thumbCol">
      <button class="thumb-scroll-btn" onclick="scrollThumbs(-1)">▲</button>
      @php $images = $product->images; @endphp
      @foreach($images as $index => $img)
        <div class="thumb-item {{ $index === 0 ? 'active' : '' }}"
             onclick="changeImage({{ $index }}, this)"
             data-index="{{ $index }}">
          <img src="{{ asset('uploads/products/' . $img->image) }}" alt="{{ $product->name }}">
        </div>
      @endforeach
      @if($images->isEmpty())
        <div class="thumb-item active">
          <img src="{{ asset('uploads/products/default.png') }}" alt="{{ $product->name }}">
        </div>
      @endif
      <button class="thumb-scroll-btn" onclick="scrollThumbs(1)">▼</button>
    </div>

    <!-- MAIN IMAGE with ZOOM -->
    <div class="main-img-col">
      <div class="quick-badge">⚡ Quick delivery</div>
      <div class="zoom-container" id="zoomContainer">
        <img id="mainImage"
             src="{{ $images->isNotEmpty() ? asset('uploads/products/' . $images->first()->image) : asset('uploads/products/default.png') }}"
             alt="{{ $product->name }}">
        <div class="zoom-lens" id="zoomLens"></div>
      </div>
      @if($images->count() > 1)
      <div class="main-img-nav">
        <button onclick="prevImage()">‹</button>
        <button onclick="nextImage()">›</button>
      </div>
      @endif
    </div>

  </div>{{-- end img-sticky-wrap --}}

  
  <!-- RIGHT: PRODUCT INFO (scrolls normally) -->
  <div class="info-col">
       <a class="brand-link">{{ $product->brand->name ?? 'Brand' }}</a>
      <div class="product-title">{{ $product->name }}</div>

      @php
       
        $reviews = $product->reviews()->latest()->get();
        $barCounts = [5=>0, 4=>0, 3=>0, 2=>0, 1=>0];
        foreach($reviews as $r) { $barCounts[$r->rating] = ($barCounts[$r->rating] ?? 0) + 1; }
        $maxBar = max($barCounts) ?: 1;
      @endphp

      {{-- ⭐ TOP RATING ROW --}}
      <div class="rating-row">
        <div class="stars" id="starDisplay">
          @for($i = 1; $i <= 5; $i++)
            <span class="dstar {{ $avg >= $i ? 'active' : '' }}">★</span>
          @endfor
        </div>
        <span class="rating-num" id="ratingAvg">{{ number_format($avg, 1) }}</span>
        <span class="rating-count" id="ratingCount">({{ $count }})</span>
        <div class="rating-divider"></div>
        <a href="#reviews" class="review-link">View all reviews</a>
      </div>

      @if($product->weight)
      <div class="pack-section">
        <div class="pack-label">Pack Size</div>
        <div class="pack-options">
          <div class="pack-opt selected">{{ $product->weight }}</div>
        </div>
      </div>
      @endif

      <div class="price-section">

    <div class="price-row">
        <span class="price-now">₹{{ $product->price }}</span>

        @if($product->sale_price)
            <span class="price-mrp">₹{{ $product->sale_price }}</span>

            @php
                $off = round((($product->sale_price - $product->price) / $product->sale_price) * 100);
            @endphp

            @if($off > 0)
                <span class="price-off">{{ $off }}% OFF</span>
            @endif
        @endif
    </div>

    {{-- STOCK --}}
    <div style="margin-top:12px;display:flex;align-items:center;gap:8px;">
        @if($product->isInStock())
            <span style="color:#28a745;font-weight:600;">✓ In Stock</span>
            <span style="color:#666;">({{ $product->stockQuantity() }} items)</span>
        @else
            <span style="color:#dc3545;font-weight:600;">✗ Out of Stock</span>
        @endif
    </div>

    <div class="price-note">Inclusive of all taxes</div>

</div>

      <button class="add-cart-btn" 
              id="addCartBtn" 
              onclick="addToCart({{ $product->id }})"
              {{ $product->isOutOfStock() ? 'disabled' : '' }}
              style="{{ $product->isOutOfStock() ? 'opacity: 0.6; cursor: not-allowed; background-color: #ccc;' : '' }}">
        🛒 {{ $product->isInStock() ? 'Add to Cart' : 'Out of Stock' }}
      </button>

      <div class="action-row">
        <button class="wish-btn" id="wishBtn" onclick="toggleWishlist()">
          <i class="bi bi-heart" id="wishIcon"></i> Wishlist
        </button>
        <button class="share-btn"><i class="bi bi-share"></i> Share</button>
      </div>

      <div class="accordion">
        <div class="acc-header open" onclick="toggleAcc(this)">
          Product Information <span class="chevron">▼</span>
        </div>
        <div class="acc-body open">
          <table class="info-table">
            <tr><td>Brand</td><td>{{ $product->brand->name ?? '–' }}</td></tr>
            <tr><td>Sold By</td><td>Reliance Retail Limited</td></tr>
            <tr><td>Country of Origin</td><td>India</td></tr>
            @if($product->weight)
            <tr><td>Weight / Pack Size</td><td>{{ $product->weight }}</td></tr>
            @endif
            @if($product->sku ?? $product->id)
            <tr><td>Article ID</td><td>{{ $product->sku ?? $product->id }}</td></tr>
            @endif
            @if($product->description)
            <tr><td>Description</td><td>{{ Str::limit($product->description, 200) }}</td></tr>
            @endif
          </table>
        </div>
      </div>

      {{-- ══ RATINGS & REVIEWS SECTION ══ --}}
      <div class="rev-section" id="reviews">
        <div class="rev-section-title">Ratings &amp; reviews</div>

        {{-- SUMMARY --}}
        <div class="rev-summary">
          <div class="rev-big-score">
            <div class="rev-big-num" id="revBigNum">{{ number_format($avg, 1) }}</div>
            <div class="rev-big-stars" id="revBigStars">
              @for($i = 1; $i <= 5; $i++)
                <span class="rev-bstar {{ $avg >= $i ? 'on' : '' }}">★</span>
              @endfor
            </div>
            <div class="rev-big-sub" id="revBigSub">{{ $count }} ratings</div>
          </div>

          <div class="rev-bars">
            @foreach([5,4,3,2,1] as $star)
          @php
  $pct = $count > 0 ? round(($barCounts[$star] / $count) * 100) : 0;
@endphp
              <div class="rev-bar-row">
                <span class="rev-bar-label">{{ $star }}</span>
                <div class="rev-bar-track">
                  <div class="rev-bar-fill" id="bar{{ $star }}" style="width:{{ $pct }}%"></div>
                </div>
                <span class="rev-bar-count" id="cnt{{ $star }}">{{ $barCounts[$star] }}</span>
              </div>
            @endforeach
          </div>
        </div>

        {{-- REVIEW FORM --}}
        <div class="rev-form-box">
          <div class="rev-form-label">Rate this product</div>
          <div class="rev-input-stars" id="reviewStarBox">
            @for($i = 1; $i <= 5; $i++)
              <span class="rev-istar" data-value="{{ $i }}">★</span>
            @endfor
          </div>
          <input type="hidden" id="rating" value="0">
          <div class="rev-form-label" style="margin-top:10px">Write your experience</div>
          <textarea id="reviewText" class="rev-textarea" placeholder="Share details about your purchase..."></textarea>
          <button type="button" class="rev-sub-btn" id="subBtn" onclick="submitReview({{ $product->id }})">
            Submit review
          </button>
          <div class="rev-toast" id="revToast">Your review has been submitted!</div>
        </div>

        {{-- REVIEW LIST --}}
        <div class="rev-list-head">
          <span id="reviewListCount">{{ $count }} reviews</span>
        </div>
        <div id="reviewList">
          @foreach($reviews as $r)
            <div class="rev-card">
              <div class="rev-card-top">
                <div class="rev-avatar">U</div>
                <div>
                 <div class="rev-name">
    {{ $r->user->name ?? 'Guest' }}
</div>
                  <div class="rev-date">{{ $r->created_at->diffForHumans() }}</div>
                </div>
              </div>
              <div class="rev-stars">
                @for($i=1; $i<=5; $i++)
                  <span class="rev-rstar {{ $r->rating >= $i ? 'on' : '' }}">★</span>
                @endfor
              </div>
              <div class="rev-verified">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#2e7d32" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                Verified purchase
              </div>
              <p class="rev-text">{{ $r->review }}</p>
            </div>
          @endforeach
        </div>

      </div>{{-- end rev-section --}}

    </div>{{-- end info-col --}}

</div>
</div>{{-- end page --}}

<!-- SIMILAR PRODUCTS -->
@if($relatedProducts->count())
<div class="similar-section">
  <h2>🛍 Similar Products</h2>
  <div class="similar-grid">
    @foreach($relatedProducts as $item)
    <a href="{{ route('product.show', $item->slug) }}" class="similar-card">
      <img src="{{ $item->images->first() ? asset('uploads/products/'.$item->images->first()->image) : asset('uploads/products/default.png') }}">
      <div class="similar-name">{{ Str::limit($item->name, 40) }}</div>
      <div class="similar-price">₹{{ $item->price }}</div>
    </a>
    @endforeach
  </div>
</div>
@endif

<!-- Zoom Flyout -->
<div id="zoomFlyout">
  <img id="zoomFlyoutImg" src="" alt="zoom view">
</div>

<script>
@php
  $imageUrls = $images->isNotEmpty()
    ? $images->map(fn($i) => asset('uploads/products/' . $i->image))->toJson()
    : json_encode([asset('uploads/products/default.png')]);
@endphp

const imageList = {!! $imageUrls !!};
let currentIndex = 0;

const ZOOM      = 2.8;
const LENS_SIZE = 120;
const FLY_W     = 420;
const FLY_H     = 420;

const zoomContainer = document.getElementById('zoomContainer');
const mainImg       = document.getElementById('mainImage');
const lens          = document.getElementById('zoomLens');
const flyout        = document.getElementById('zoomFlyout');
const flyoutImg     = document.getElementById('zoomFlyoutImg');

if (zoomContainer && mainImg && lens && flyout && flyoutImg) {
    flyoutImg.src = mainImg.src;

    zoomContainer.addEventListener('mouseenter', () => {
        flyoutImg.src = mainImg.src;
        lens.style.display = 'block';
        flyout.style.display = 'block';
    });
    zoomContainer.addEventListener('mouseleave', () => {
        lens.style.display = 'none';
        flyout.style.display = 'none';
    });
    zoomContainer.addEventListener('mousemove', (e) => {
        const imgRect = mainImg.getBoundingClientRect();
        const cRect   = zoomContainer.getBoundingClientRect();
        const half    = LENS_SIZE / 2;
        const lensX   = Math.max(0, Math.min(e.clientX - imgRect.left - half, imgRect.width  - LENS_SIZE));
        const lensY   = Math.max(0, Math.min(e.clientY - imgRect.top  - half, imgRect.height - LENS_SIZE));

        lens.style.left = (imgRect.left - cRect.left + lensX) + 'px';
        lens.style.top  = (imgRect.top  - cRect.top  + lensY) + 'px';

        const flyLeft = cRect.right + 12;
        const flyTop  = Math.max(10, Math.min(e.clientY - FLY_H / 2, window.innerHeight - FLY_H - 10));
        flyout.style.left = flyLeft + 'px';
        flyout.style.top  = flyTop  + 'px';

        const scaledW = imgRect.width  * ZOOM;
        const scaledH = imgRect.height * ZOOM;
        flyoutImg.style.width  = scaledW + 'px';
        flyoutImg.style.height = scaledH + 'px';

        const ratioX = (lensX + half) / imgRect.width;
        const ratioY = (lensY + half) / imgRect.height;
        flyoutImg.style.left = -(ratioX * scaledW - FLY_W / 2) + 'px';
        flyoutImg.style.top  = -(ratioY * scaledH - FLY_H / 2) + 'px';
    });
}

function changeImage(index, thumbEl) {
    currentIndex = index;
    mainImg.style.opacity = '0';
    setTimeout(() => {
        mainImg.src    = imageList[index];
        flyoutImg.src  = imageList[index];
        mainImg.style.opacity = '1';
    }, 150);
    document.querySelectorAll('.thumb-item').forEach(t => t.classList.remove('active'));
    if (thumbEl) { thumbEl.classList.add('active'); }
    else { const t = document.querySelectorAll('.thumb-item')[index]; if (t) t.classList.add('active'); }
}
function prevImage() { changeImage((currentIndex - 1 + imageList.length) % imageList.length, null); }
function nextImage() { changeImage((currentIndex + 1) % imageList.length, null); }
function scrollThumbs(dir) { document.getElementById('thumbCol').scrollBy({ top: dir * 100, behavior: 'smooth' }); }

// Cart
function addToCart(productId) {
    const btn = document.getElementById('addCartBtn');
    btn.disabled = true;
    btn.innerHTML = '⏳ Adding...';

    fetch(`/cart/add/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
    })
    .then(res => {
        // 🔥 check login/auth error
        if (res.status === 401) {
            window.location.href = "/login";
            return;
        }
        return res.json();
    })
    .then(data => {
        if (!data) return;

        if (data.success) {
            window.location.href = "/cart";
        } else {
            btn.innerHTML = '❌ Failed';
            btn.disabled = false;
        }
    })
    .catch(() => {
        btn.innerHTML = '❌ Error';
        btn.disabled = false;
    });
}

// Wishlist
let wishlisted = false;
function toggleWishlist() {
    wishlisted = !wishlisted;
    document.getElementById('wishBtn').classList.toggle('wishlisted', wishlisted);
    document.getElementById('wishIcon').className = wishlisted ? 'bi bi-heart-fill' : 'bi bi-heart';
}

// Accordion
function toggleAcc(header) {
    header.classList.toggle('open');
    header.nextElementSibling.classList.toggle('open');
}

// ══ REVIEW SYSTEM ══
let selectedRating = 0;

let ratingCounts = {
    1: {{ $barCounts[1] ?? 0 }},
    2: {{ $barCounts[2] ?? 0 }},
    3: {{ $barCounts[3] ?? 0 }},
    4: {{ $barCounts[4] ?? 0 }},
    5: {{ $barCounts[5] ?? 0 }}
};
let totalRatingCount = {{ $count }};
let totalRatingSum   = {{ $reviews->sum('rating') }};


// Star hover + click
document.querySelectorAll('#reviewStarBox .rev-istar').forEach((star, idx, all) => {
    star.addEventListener('mouseenter', () => all.forEach((s,i) => s.classList.toggle('hov', i <= idx)));
    star.addEventListener('mouseleave', () => all.forEach((s,i) => {
        s.classList.remove('hov');
        s.classList.toggle('on', i < selectedRating);
    }));
    star.addEventListener('click', function () {
        selectedRating = parseInt(this.dataset.value);
        document.getElementById('rating').value = selectedRating;
        all.forEach((s,i) => s.classList.toggle('on', i < selectedRating));
    });
});

function submitReview(productId) {
    const rating = document.getElementById('rating').value;
    const review = document.getElementById('reviewText').value.trim();

    if (!rating || rating == 0) { 
        alert('Please select a rating!'); 
        return; 
    }

    if (!review) { 
        alert('Please write a review!'); 
        return; 
    }

    const btn = document.getElementById('subBtn');
    btn.disabled = true;
    btn.textContent = 'Submitting...';

    fetch(`/product/${productId}/review`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ rating, review })
    })
    .then(r => {

        // 🔥 1. Laravel redirect (MOST IMPORTANT FIX)
        if (r.redirected) {
            window.location.href = r.url;
            return;
        }

        // 🔥 2. Unauthorized / Forbidden
        if (!r.ok || r.status === 401 || r.status === 403) {
            window.location.href = "/login";
            return;
        }

        return r.json();
    })
    .then(data => {

        if (!data || !data.success) {
            btn.disabled = false;
            btn.textContent = 'Submit review';
            return;
        }

        // ==============================
        // 🔥 UPDATE COUNTS
        // ==============================
        totalRatingCount++;
        totalRatingSum += parseInt(rating);

        const rInt = parseInt(rating);
        ratingCounts[rInt] = (ratingCounts[rInt] || 0) + 1;

        const newAvg = (totalRatingSum / totalRatingCount).toFixed(1);

        document.getElementById('ratingAvg').textContent = newAvg;
        document.getElementById('ratingCount').textContent = `(${totalRatingCount})`;

        const rnd = Math.round(parseFloat(newAvg));

        document.querySelectorAll('#starDisplay .dstar')
            .forEach((s, i) => s.classList.toggle('active', i < rnd));

        document.getElementById('revBigNum').textContent = newAvg;
        document.getElementById('revBigSub').textContent = totalRatingCount + ' ratings';
        document.getElementById('reviewListCount').textContent = totalRatingCount + ' reviews';

        document.querySelectorAll('#revBigStars .rev-bstar')
            .forEach((s, i) => s.classList.toggle('on', i < rnd));

        // ==============================
        // 🔥 UPDATE BARS
        // ==============================
        const maxBar = Math.max(...Object.values(ratingCounts)) || 1;

        [1,2,3,4,5].forEach(n => {
            const pct = Math.round((ratingCounts[n] / maxBar) * 100);
            document.getElementById('bar' + n).style.width = pct + '%';
            document.getElementById('cnt' + n).textContent = ratingCounts[n] || 0;
        });

        // ==============================
        // 🔥 ADD REVIEW CARD
        // ==============================
        const safeReview = review.replace(/</g,'&lt;').replace(/>/g,'&gt;');

        const starsHtml = [1,2,3,4,5]
            .map(i => `<span class="rev-rstar${i <= rInt ? ' on' : ''}">★</span>`)
            .join('');

        document.getElementById('reviewList').insertAdjacentHTML('afterbegin',
            `<div class="rev-card">
                <div class="rev-card-top">
                    <div class="rev-avatar">Y</div>
                    <div>
                        <div class="rev-name">You</div>
                        <div class="rev-date">Just now</div>
                    </div>
                </div>
                <div class="rev-stars">${starsHtml}</div>
                <p class="rev-text">${safeReview}</p>
            </div>`
        );

        // ==============================
        // 🔥 RESET FORM
        // ==============================
        document.getElementById('reviewText').value = '';
        document.getElementById('rating').value = 0;
        selectedRating = 0;

        document.querySelectorAll('#reviewStarBox .rev-istar')
            .forEach(s => s.classList.remove('on'));

        // ==============================
        const t = document.getElementById('revToast');
        t.style.display = 'block';
        setTimeout(() => t.style.display = 'none', 3000);

        btn.disabled = false;
        btn.textContent = 'Submit review';
    })
    .catch(() => {
        btn.disabled = false;
        btn.textContent = 'Submit review';
    });
}
</script>

@include('master.footer')