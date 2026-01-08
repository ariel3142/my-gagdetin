<section id="smart-watches" class="product-store padding-large position-relative">
    <div class="container">
        <div class="row">
            <div class="display-header d-flex justify-content-between pb-3">
                <h2 class="display-7 text-dark text-uppercase">PC Parts</h2>
                <div class="btn-right">
                    <a href="shop.html" class="btn btn-medium btn-normal text-uppercase">Go to Shop</a>
                </div>
            </div>
            <div class="swiper product-watch-swiper">
    <div class="swiper-wrapper">

        @foreach ($komponen_pc as $pc)
            <div class="swiper-slide">
                <div class="product-card position-relative">

                    <div class="image-holder">
                        <img src="{{ asset('uploads/products/' . $pc->image) }}" class="img-fluid" alt="{{ $pc->name }}">
                    </div>

                    <div class="cart-concern position-absolute">
                        <form action="{{ route('cart.add') }}" method="POST" class="d-flex">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $pc->id }}">
                            <button type="submit" class="btn btn-medium btn-black w-100">
                                Add to Cart
                                <svg class="cart-outline"><use xlink:href="#cart-outline"></use></svg>
                            </button>
                        </form>
                    </div>

                    <div class="card-detail d-flex justify-content-between align-items-baseline pt-3">
                        <h3 class="card-title text-uppercase">
                            <a href="#">{{ $pc->name }}</a>
                        </h3>
                        <span class="item-price text-primary">
                            Rp {{ number_format($pc->price, 0, ',', '.') }}
                        </span>
                    </div>

                </div>
            </div>
        @endforeach

    </div>
</div>

        </div>
    </div>
    <div class="swiper-pagination position-absolute text-center"></div>
</section>
