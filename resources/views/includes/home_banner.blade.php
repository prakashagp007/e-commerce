
<!-- ================= HERO SECTION ================= -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <span class="hero-badge">
                    ✨ Quality Products at Best Prices
                </span>

                <h1>
                    Find Everything You Need
                    <span>In One Place</span>
                </h1>

                <p>
                    Explore our wide range of quality products with
                    affordable prices, reliable service and easy shopping.
                </p>

                <div class="hero-buttons">
                    <a href="#productcards" class="btn btn-warning hero-btn">
                        Shop Now <i class="bi bi-arrow-right"></i>
                    </a>

                    <a href="#why-us" class="btn btn-outline-dark hero-outline-btn">
                        Why Choose Us?
                    </a>
                </div>
            </div>

            <div class="col-lg-6 text-center">
                <div class="hero-image-wrapper">

                    @if ($data->count())
                        <img src="{{ asset('uploads/products/' . $data->first()->image) }}"
                            alt="{{ $data->first()->name }}" class="hero-product-image">
                    @else
                        <i class="bi bi-bag hero-placeholder"></i>
                    @endif

                    <div class="floating-card card-one">
                        <i class="bi bi-check-circle-fill"></i>
                        Quality Products
                    </div>

                    <div class="floating-card card-two">
                        <i class="bi bi-truck"></i>
                        Easy Shopping
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
