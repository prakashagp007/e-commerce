{{-- <div class="container mt-4" id="productcards">

    <h2 class="text-secondary text-center"> Our Products</h2>

    <div class="row">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @forelse($data as $product)
            <div class="col-lg-4 col-md-6 col-sm-12 mb-3">

                <a href="{{ route('singleproduct.show', $product->slug) }}" class="text-decoration-none">

                    <div class="product-card">

                        <div class="product-image">

                            <img src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->name }}">

                            @if ($product->status)
                                <span class="status in-stock">In Stock</span>
                            @else
                                <span class="status out-stock">Out of Stock</span>
                            @endif

                        </div>

                        <div class="product-body">

                            <h5>{{ $product->name }}</h5>

                            <div class="price">
                                ₹{{ number_format($product->price, 2) }}
                            </div>

                            <div class="product-meta">

                                <span>
                                    <i class="bi bi-box-seam"></i>
                                    Qty : {{ $product->qty }}
                                </span>

                            </div>

                            <form method="POST" action="{{ route('cart.add', $product->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-warning">Add to Cart</button>
                            </form>

                        </div>

                    </div>

                </a>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-warning text-center">
                    No Products Found
                </div>

            </div>
        @endforelse

    </div>

</div> --}}




{{-- why choose us --}}

<!-- ================= WHY CHOOSE US ================= -->
<section class="why-section" id="why-us">

    <div class="container">

        <div class="section-heading">
            <span>OUR ADVANTAGES</span>
            <h2>Why Choose Us?</h2>
            <p>
                We focus on quality, value and a simple shopping experience.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-patch-check"></i>
                    </div>

                    <h4>Quality Products</h4>

                    <p>
                        Carefully selected products with a focus on quality
                        and reliability.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>

                    <h4>Best Prices</h4>

                    <p>
                        Get great products at competitive and affordable
                        prices.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-cart-check"></i>
                    </div>

                    <h4>Easy Shopping</h4>

                    <p>
                        Browse products and add your favourites to the cart
                        with ease.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-headset"></i>
                    </div>

                    <h4>Customer Support</h4>

                    <p>
                        We're here to help you whenever you need assistance.
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>

{{-- product section --}}


<!-- ================= PRODUCTS SECTION ================= -->
<section class="products-section" id="productcards">

    <div class="container">

        <div class="products-header">

            <div>
                <span>EXPLORE OUR COLLECTION</span>
                <h2>Featured Products</h2>
            </div>

            <a href="{{ route('products.index') }}" class="view-all">
                View All Products
                <i class="bi bi-arrow-up-right"></i>
            </a>
            {{-- <a href="#productcards" class="view-all">
                View All Products
                <i class="bi bi-arrow-down"></i>
            </a> --}}

        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-4">

            @forelse($data as $product)
                <div class="col-lg-4 col-md-6">

                    <div class="modern-product-card">

                        <div class="modern-product-image">

                            <a href="{{ route('singleproduct.show', $product->slug) }}">

                                <img src="{{ asset('uploads/products/' . $product->image) }}"
                                    alt="{{ $product->name }}">

                            </a>

                            @if ($product->status)
                                <span class="stock-badge available">
                                    <i class="bi bi-check-circle"></i>
                                    In Stock
                                </span>
                            @else
                                <span class="stock-badge unavailable">
                                    Out of Stock
                                </span>
                            @endif

                        </div>

                        <div class="modern-product-body">

                            <div class="product-small-title">
                                PRODUCT
                            </div>

                            <a href="{{ route('singleproduct.show', $product->slug) }}" class="product-title">

                                {{ $product->name }}

                            </a>

                            <div class="modern-product-bottom">

                                <div>

                                    <div class="modern-price">
                                        ₹{{ number_format($product->price, 2) }}
                                    </div>

                                    <small>
                                        Available Qty: {{ $product->qty }}
                                    </small>

                                </div>

                                @if ($product->status)
                                    <form method="POST" action="{{ route('cart.add', $product->id) }}">

                                        @csrf

                                        <button type="submit" class="cart-button">

                                            <i class="bi bi-cart-plus"></i>

                                        </button>

                                    </form>
                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="empty-products">
                        <i class="bi bi-box-seam"></i>

                        <h4>No Products Found</h4>

                        <p>
                            Products will appear here once they are available.
                        </p>
                    </div>

                </div>
            @endforelse

        </div>

    </div>

</section>

{{-- cta --}}


<!-- ================= CTA SECTION ================= -->
<section class="cta-section">

    <div class="container">

        <div class="cta-box">

            <div class="row align-items-center">

                <div class="col-lg-8">

                    <span class="cta-label">
                        START SHOPPING TODAY
                    </span>

                    <h2>
                        Looking for the right product?
                    </h2>

                    <p>
                        Explore our collection and find quality products
                        that match your needs.
                    </p>

                </div>

                <div class="col-lg-4 text-lg-end">

                    <a href="#productcards" class="cta-button">
                        Explore Products
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>
