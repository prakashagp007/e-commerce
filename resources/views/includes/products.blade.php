<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f7f7f7;
            color: #222;
        }

        /* =========================
           HEADER
        ========================= */

        .products-hero {
            background: #fff;
            padding: 55px 0;
            border-bottom: 1px solid #eee;
        }

        .products-hero h1 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .products-hero p {
            color: #777;
            margin: 0;
        }


        /* =========================
           FILTER SIDEBAR
        ========================= */

        .filter-card {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            border: 1px solid #eee;
            position: sticky;
            top: 20px;
        }

        .filter-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .filter-label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 11px 13px;
            border-color: #ddd;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: none;
            border-color: #f0ad00;
        }

        .filter-btn {
            background: #f0ad00;
            border: none;
            color: #fff;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
        }

        .filter-btn:hover {
            background: #222;
            color: #fff;
        }

        .clear-filter {
            display: block;
            text-align: center;
            margin-top: 12px;
            color: #777;
            text-decoration: none;
            font-size: 14px;
        }


        /* =========================
           PRODUCT TOP BAR
        ========================= */

        .products-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .products-count {
            color: #777;
            font-size: 14px;
        }

        .sort-select {
            width: 210px;
        }


        /* =========================
           PRODUCT CARD
        ========================= */

        .product-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #eee;
            height: 100%;
            transition: .3s ease;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, .08);
        }

        .product-image {
            height: 250px;
            background: #f7f7f7;
            position: relative;
            overflow: hidden;
        }

        .product-image a {
            display: block;
            width: 100%;
            height: 100%;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 20px;
            transition: .4s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.06);
        }


        /* =========================
           STOCK
        ========================= */

        .stock-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
        }

        .in-stock {
            background: #dcfce7;
            color: #15803d;
        }

        .out-stock {
            background: #fee2e2;
            color: #dc2626;
        }


        /* =========================
           PRODUCT BODY
        ========================= */

        .product-body {
            padding: 20px;
        }

        .product-category {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #aaa;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .product-name {
            display: block;
            text-decoration: none;
            color: #222;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .product-name:hover {
            color: #e0a000;
        }

        .product-price {
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .product-qty {
            font-size: 12px;
            color: #999;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 18px;
        }

        .add-cart-btn {
            width: 45px;
            height: 45px;
            border: none;
            border-radius: 10px;
            background: #f0ad00;
            color: white;
            font-size: 18px;
            transition: .3s;
        }

        .add-cart-btn:hover {
            background: #222;
        }


        /* =========================
           EMPTY
        ========================= */

        .empty-products {
            background: #fff;
            border-radius: 16px;
            padding: 80px 20px;
            text-align: center;
        }

        .empty-products i {
            font-size: 55px;
            color: #ddd;
        }

        .empty-products h4 {
            margin-top: 15px;
        }

        .empty-products p {
            color: #888;
        }


        /* =========================
           PAGINATION
        ========================= */

        .pagination-wrapper {
            margin-top: 40px;
        }

        .pagination .page-link {
            color: #222;
            border-radius: 8px;
            margin: 0 3px;
        }

        .pagination .active .page-link {
            background: #f0ad00;
            border-color: #f0ad00;
            color: white;
        }


        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 991px) {

            .filter-card {
                position: static;
                margin-bottom: 30px;
            }

        }

        @media (max-width: 576px) {

            .products-hero h1 {
                font-size: 32px;
            }

            .products-topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .sort-select {
                width: 100%;
            }

        }
    </style>

</head>


<body>


    <!-- =========================
     PAGE HEADER
========================= -->

    <section class="products-hero">

        <div class="container">

            <div class="row">

                <div class="col-lg-8">

                    <h1>Our Products</h1>

                    <p>
                        Explore our collection and find the perfect products
                        for your needs.
                    </p>

                </div>

            </div>

        </div>

    </section>



    <!-- =========================
     PRODUCTS
========================= -->

    <section class="py-5">

        <div class="container">

            <div class="row g-4">


                <!-- =========================
                 FILTER SIDEBAR
            ========================= -->

                <div class="col-lg-3">

                    <div class="filter-card">

                        <div class="filter-title">

                            <i class="bi bi-sliders me-2"></i>

                            Filter Products

                        </div>


                        <form action="{{ route('products.index') }}" method="GET">


                            <!-- SEARCH -->

                            <div class="mb-4">

                                <label class="filter-label">
                                    Search
                                </label>

                                <input type="text" name="search" class="form-control"
                                    placeholder="Search products..." value="{{ request('search') }}">

                            </div>


                            <!-- CATEGORY -->

                            <!-- CATEGORY -->
                            <div class="mb-4">
                                <label class="filter-label">Category</label>
                                <select name="category" class="form-select">
                                    <option value="">All Categories</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>


                            <!-- STOCK -->

                            <div class="mb-4">

                                <label class="filter-label">
                                    Availability
                                </label>

                                <select name="stock" class="form-select">

                                    <option value="">
                                        All Products
                                    </option>

                                    <option value="in_stock" {{ request('stock') == 'in_stock' ? 'selected' : '' }}>

                                        In Stock

                                    </option>

                                    <option value="out_stock" {{ request('stock') == 'out_stock' ? 'selected' : '' }}>

                                        Out of Stock

                                    </option>

                                </select>

                            </div>


                            <!-- PRICE -->

                            <div class="mb-4">

                                <label class="filter-label">
                                    Price Range
                                </label>

                                <div class="row g-2">

                                    <div class="col-6">

                                        <input type="number" name="min_price" class="form-control" placeholder="Min"
                                            value="{{ request('min_price') }}">

                                    </div>

                                    <div class="col-6">

                                        <input type="number" name="max_price" class="form-control" placeholder="Max"
                                            value="{{ request('max_price') }}">

                                    </div>

                                </div>

                            </div>


                            <button type="submit" class="filter-btn">

                                <i class="bi bi-funnel me-1"></i>

                                Apply Filters

                            </button>


                            <a href="{{ route('products.index') }}" class="clear-filter">

                                Clear All Filters

                            </a>

                        </form>

                    </div>

                </div>



                <!-- =========================
                 PRODUCTS AREA
            ========================= -->

                <div class="col-lg-9">


                    <!-- TOP BAR -->

                    <div class="products-topbar">

                        <div class="products-count">

                            Showing
                            <strong>{{ $products->firstItem() ?? 0 }}</strong>
                            -
                            <strong>{{ $products->lastItem() ?? 0 }}</strong>

                            of

                            <strong>{{ $products->total() }}</strong>
                            products

                        </div>


                        <!-- SORT -->

                        <form action="{{ route('products.index') }}" method="GET">

                            {{-- Preserve filters --}}

                            <input type="hidden" name="search" value="{{ request('search') }}">

                            <input type="hidden" name="category" value="{{ request('category') }}">

                            <input type="hidden" name="stock" value="{{ request('stock') }}">

                            <input type="hidden" name="min_price" value="{{ request('min_price') }}">

                            <input type="hidden" name="max_price" value="{{ request('max_price') }}">


                            <select name="sort" class="form-select sort-select" onchange="this.form.submit()">

                                <option value="">
                                    Latest Products
                                </option>

                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>

                                    Price: Low to High

                                </option>

                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>

                                    Price: High to Low

                                </option>

                                <option value="name_az" {{ request('sort') == 'name_az' ? 'selected' : '' }}>

                                    Name: A-Z

                                </option>

                                <option value="name_za" {{ request('sort') == 'name_za' ? 'selected' : '' }}>

                                    Name: Z-A

                                </option>

                            </select>

                        </form>

                    </div>



                    <!-- PRODUCT GRID -->

                    @if ($products->count())

                        <div class="row g-4">

                            @foreach ($products as $product)
                                <div class="col-xl-4 col-md-6">

                                    <div class="product-card">


                                        <!-- IMAGE -->

                                        <div class="product-image">

                                            <a href="{{ route('singleproduct.show', $product->slug) }}">

                                                <img src="{{ asset('uploads/products/' . $product->image) }}"
                                                    alt="{{ $product->name }}">

                                            </a>


                                            @if ($product->status)
                                                <span class="stock-badge in-stock">

                                                    <i class="bi bi-check-circle me-1"></i>

                                                    In Stock

                                                </span>
                                            @else
                                                <span class="stock-badge out-stock">

                                                    Out of Stock

                                                </span>
                                            @endif

                                        </div>



                                        <!-- BODY -->

                                        <div class="product-body">


                                            @if ($product->category)
                                                <div class="product-category">
                                                    {{ $product->category->name }} {{-- ->name add pannu --}}
                                                </div>
                                            @endif


                                            <a href="{{ route('singleproduct.show', $product->slug) }}"
                                                class="product-name">

                                                {{ $product->name }}

                                            </a>


                                            <div class="product-price">

                                                ₹{{ number_format($product->price, 2) }}

                                            </div>


                                            <div class="product-qty">

                                                Available Qty:
                                                {{ $product->qty }}

                                            </div>


                                            <div class="product-footer">


                                                @if ($product->status)
                                                    <span class="text-success small">

                                                        <i class="bi bi-box-seam"></i>

                                                        Available

                                                    </span>


                                                    <form method="POST"
                                                        action="{{ route('cart.add', $product->id) }}">

                                                        @csrf

                                                        <button type="submit" class="add-cart-btn"
                                                            title="Add to Cart">

                                                            <i class="bi bi-cart-plus"></i>

                                                        </button>

                                                    </form>
                                                @else
                                                    <span class="text-danger small">

                                                        Currently unavailable

                                                    </span>
                                                @endif


                                            </div>

                                        </div>

                                    </div>

                                </div>
                            @endforeach

                        </div>



                        <!-- PAGINATION -->

                        <div class="pagination-wrapper">

                            {{ $products->links('pagination::bootstrap-5') }}

                        </div>
                    @else
                        <!-- EMPTY -->

                        <div class="empty-products">

                            <i class="bi bi-search"></i>

                            <h4>No Products Found</h4>

                            <p>
                                Try changing your search or filter options.
                            </p>

                            <a href="{{ route('products.index') }}" class="btn btn-warning mt-2">

                                Clear Filters

                            </a>

                        </div>


                    @endif

                </div>

            </div>

        </div>

    </section>


</body>

</html>
