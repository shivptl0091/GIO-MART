@include('master.header')
<body style="font-family:Arial;background:#f5f5f5;">

<div style="max-width:1100px;margin:30px auto;">

    <h2>Search Results for "{{ $q }}"</h2>

    @if($products->count() > 0)

        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:15px;margin-top:20px;">

            @foreach($products as $p)

                <a href="/product/{{ $p->slug }}"
                   style="background:#fff;padding:10px;border-radius:10px;text-decoration:none;color:#000;">

                 <img src="{{ asset('uploads/products/' . optional($p->images->first())->image) }}"
     style="width:100%;height:150px;object-fit:contain;">
                        

                    <div style="font-size:14px;font-weight:600;margin-top:10px;">
                        {{ $p->name }}
                    </div>

                    <div style="color:#19a0a0;font-weight:700;">
                        ₹{{ $p->price }}
                    </div>

                </a>

            @endforeach

        </div>

    @else

        <div style="text-align:center;margin-top:50px;">
            <h3>No Products Found 😢</h3>
            <a href="/" style="color:#19a0a0;">Go Back Home</a>
        </div>

    @endif

</div>
@include('master.footer')