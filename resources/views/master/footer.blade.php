</div><!-- end page -->

<!-- ══ FOOTER ══ -->
<footer>
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-col">
        <div style="font-size:18px;font-weight:800;color:#fff;margin-bottom:12px">Jio<span style="color:#e31e24">Mart</span></div>
        <div style="font-size:12px;line-height:1.8;max-width:220px">India's favourite one-stop shop for groceries, electronics, fashion &amp; more with lowest prices guaranteed.</div>
      </div>
  <div class="footer-col">
    <h4>Quick Links</h4>

    @foreach($categories as $category)
        <a href="{{ url('/category/'.$category->slug) }}">
            {{ $category->name }}
        </a>
    @endforeach
</div>
      <div class="footer-col">
        <h4>Customer Service</h4>
        <a>Track Order</a><a>Return &amp; Refund</a><a>Coupons</a><a>Help Center</a>
      </div>
      <div class="footer-col">
        <h4>Contact</h4>
        <a>📞 8141493411</a>
        <a>📧 shiv0091@gmail.com</a>
        <a>Mon-Sun 8AM – 8PM</a>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="fb-logo">Jio<span>Mart</span> &nbsp;<span style="color:#666;font-weight:400;font-size:11px">© 2026 Reliance Retail Ltd. All Rights Reserved.</span></div>
      <div style="display:flex;gap:16px">
        <a style="color:#666;cursor:pointer">Privacy Policy</a>
        <a style="color:#666;cursor:pointer">Terms of Use</a>
        <a style="color:#666;cursor:pointer">Sitemap</a>
      </div>
    </div>
  </div>
</footer>

<script>
  let cartCount = 0;

  function addCart(btn) {
    cartCount++;
    document.getElementById('cartBadge').textContent = cartCount;
    btn.textContent = '✓ Added';
    btn.classList.add('added');
    setTimeout(() => {
      btn.textContent = 'Add';
      btn.classList.remove('added');
    }, 1400);
  }

  function scrollShelf(id, dir) {
    const el = document.getElementById(id);
    el.scrollBy({ left: dir * 600, behavior: 'smooth' });
  }

  // Subnav click
  document.querySelectorAll('.subnav-item').forEach(item => {
    item.addEventListener('click', function() {
      document.querySelectorAll('.subnav-item').forEach(i => i.classList.remove('active'));
      this.classList.add('active');
    });
  });

  // Wishlist toggle
  document.querySelectorAll('.pcard-wish').forEach(w => {
    w.addEventListener('click', function(e) {
      e.stopPropagation();
      this.textContent = this.textContent === '♡' ? '♥' : '♡';
      this.style.color = this.textContent === '♥' ? '#e31e24' : '#bbb';
    });
  });

  // Search placeholder rotate
  const searches = ["Search for 'Fruits'", "Search for 'Rice'", "Search for 'Milk'", "Search for 'Snacks'"];
  let si = 0;
  setInterval(() => {
    si = (si + 1) % searches.length;
    document.getElementById('searchInput').placeholder = searches[si];
  }, 2500);
</script>
{{-- _____________________________________ --}}


</body>
</html>
