<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details | SW35 Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --brand: #2563eb;
            --ink: #172033;
            --muted: #6b7280;
        }

        body {
            background: #f7f8fc;
            color: var(--ink);
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
        }

        .navbar {
            background: #fff;
        }

        .brand-mark {
            color: var(--brand);
        }

        .product-detail-card {
            background: #fff;
            border: 1px solid #edf0f5;
            border-radius: 1rem;
        }

        .product-image-wrap {
            min-height: 450px;
            display: grid;
            place-items: center;
            padding: 2rem;
            background: #fff;
            border-radius: 1rem;
        }

        .product-image {
            max-width: 75%;
            max-height: 400px;
            object-fit: contain;
        }

        .category-pill {
            font-size: .75rem;
            text-transform: capitalize;
        }

        .product-title {
            font-size: 1.8rem;
            line-height: 1.4;
            font-weight: 700;
        }

        .rating {
            color: #f59e0b;
        }

        .price {
            color: var(--brand);
            font-size: 2rem;
            font-weight: 750;
        }

        .old-price {
            color: var(--muted);
            text-decoration: line-through;
        }

        .product-description {
            color: var(--muted);
            line-height: 1.8;
        }

        .stock-status {
            color: #16a34a;
            font-weight: 600;
        }

        .quantity-input {
            width: 75px;
            text-align: center;
        }

        .btn-primary {
            background: var(--brand);
            border-color: var(--brand);
        }

        .btn-primary:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
        }

        .feature-item {
            color: var(--muted);
            font-size: .9rem;
        }

        .related-card {
            height: 100%;
            background: #fff;
            border: 1px solid #edf0f5;
            border-radius: 1rem;
            overflow: hidden;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .related-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 35px rgba(20, 35, 70, .09);
        }

        .related-image-wrap {
            height: 190px;
            display: grid;
            place-items: center;
            padding: 1.5rem;
        }

        .related-image {
            max-width: 70%;
            max-height: 100%;
            object-fit: contain;
        }

        footer {
            color: #7b8495;
        }

        @media (max-width: 767px) {
            .product-image-wrap {
                min-height: 300px;
            }

            .product-title {
                font-size: 1.4rem;
            }
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar border-bottom">
    <div class="container py-2">

        <a class="navbar-brand fw-bold" href="index.html">
            <i class="bi bi-bag-check-fill brand-mark me-2"></i>
            SW35 Store
        </a>

        <div class="d-flex align-items-center gap-3">
            <a href="index.html" class="text-secondary text-decoration-none small">
                <i class="bi bi-shop me-1"></i>
                Products
            </a>

            <a href="cart.html" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-cart3"></i>
                Cart
            </a>
        </div>

    </div>
</nav>

<main class="container py-4 py-lg-5">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item">
                <a href="index.html" class="text-decoration-none">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="index.html" class="text-decoration-none">Products</a>
            </li>
            <li class="breadcrumb-item active">Product Details</li>
        </ol>
    </nav>

    <!-- Product Detail -->
    <section class="product-detail-card p-3 p-lg-4">

        <div class="row g-4 g-lg-5">

            <!-- Product Image -->
            <div class="col-lg-6">

                <div class="product-image-wrap border">
                    <img
                        src="https://fakestoreapi.com/img/81fPKd-2AYL._AC_SL1500_.jpg"
                        alt="Fjallraven Backpack"
                        class="product-image"
                    >
                </div>

            </div>

            <!-- Product Information -->
            <div class="col-lg-6">

                <div class="py-lg-3">

                        <span class="badge rounded-pill text-bg-light border category-pill mb-3">
                            Men's Clothing
                        </span>

                    <h1 class="product-title mb-3">
                        Fjallraven - Foldsack No. 1 Backpack, Fits 15 Laptops
                    </h1>

                    <!-- Rating -->
                    <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                            </span>

                        <span class="small text-secondary">
                                3.9 (120 reviews)
                            </span>
                    </div>

                    <hr>

                    <!-- Price -->
                    <div class="mb-3">
                        <span class="price">$109.95</span>
                    </div>

                    <!-- Stock -->
                    <div class="stock-status mb-3">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        In Stock
                    </div>

                    <!-- Description -->
                    <p class="product-description mb-4">
                        Your perfect pack for everyday use and walks in the
                        forest. Stash your laptop (up to 15 inches) in the
                        padded sleeve, your everyday essentials in the
                        spacious compartments, and enjoy comfortable
                        carrying wherever you go.
                    </p>

                    <!-- Quantity -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Quantity
                        </label>

                        <div class="input-group" style="max-width: 150px;">
                            <button class="btn btn-outline-secondary" type="button">
                                <i class="bi bi-dash"></i>
                            </button>

                            <input
                                type="number"
                                class="form-control quantity-input"
                                value="1"
                                min="1"
                            >

                            <button class="btn btn-outline-secondary" type="button">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex flex-wrap gap-2 mb-4">

                        <button class="btn btn-primary btn-lg px-4">
                            <i class="bi bi-cart-plus me-2"></i>
                            Add to Cart
                        </button>

                        <button class="btn btn-outline-danger btn-lg">
                            <i class="bi bi-heart"></i>
                        </button>

                    </div>

                    <hr>

                    <!-- Product Features -->
                    <div class="row g-3">

                        <div class="col-6">
                            <div class="feature-item">
                                <i class="bi bi-truck text-primary me-2"></i>
                                Free Delivery
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="feature-item">
                                <i class="bi bi-shield-check text-primary me-2"></i>
                                Secure Payment
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="feature-item">
                                <i class="bi bi-arrow-repeat text-primary me-2"></i>
                                Easy Returns
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="feature-item">
                                <i class="bi bi-headset text-primary me-2"></i>
                                Customer Support
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Product Description -->
    <section class="product-detail-card p-4 mt-4">

        <h2 class="h5 fw-bold mb-3">
            Product Description
        </h2>

        <p class="product-description mb-0">
            The Fjallraven Foldsack backpack is designed for everyday
            activities, travel, and outdoor adventures. It provides
            practical storage space, comfortable carrying, and a
            dedicated padded laptop compartment for devices up to
            15 inches.
        </p>

    </section>

    <!-- Related Products -->
    <section class="mt-5">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 fw-bold mb-0">Related Products</h2>

            <a href="index.html" class="text-decoration-none small">
                View all products
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">

            <!-- Related Product 1 -->
            <div class="col-6 col-lg-3">
                <article class="related-card">

                    <div class="related-image-wrap">
                        <img
                            src="https://fakestoreapi.com/img/71li-ujtlUL._AC_UX679_.jpg"
                            alt="Mens Casual T-Shirt"
                            class="related-image"
                        >
                    </div>

                    <div class="p-3">
                        <h3 class="fs-6 fw-semibold">
                            Mens Casual T-Shirt
                        </h3>

                        <div class="price fs-5 mb-2">$22.30</div>

                        <a href="product_detail.html"
                           class="btn btn-sm btn-outline-primary w-100">
                            View Details
                        </a>
                    </div>

                </article>
            </div>

            <!-- Related Product 2 -->
            <div class="col-6 col-lg-3">
                <article class="related-card">

                    <div class="related-image-wrap">
                        <img
                            src="https://fakestoreapi.com/img/71YXzeOuslL._AC_UY879_.jpg"
                            alt="Casual Jacket"
                            class="related-image"
                        >
                    </div>

                    <div class="p-3">
                        <h3 class="fs-6 fw-semibold">
                            Casual Jacket
                        </h3>

                        <div class="price fs-5 mb-2">$55.99</div>

                        <a href="product_detail.html"
                           class="btn btn-sm btn-outline-primary w-100">
                            View Details
                        </a>
                    </div>

                </article>
            </div>

            <!-- Related Product 3 -->
            <div class="col-6 col-lg-3">
                <article class="related-card">

                    <div class="related-image-wrap">
                        <img
                            src="https://fakestoreapi.com/img/71HblAHs5xL._AC_UY879_-2.jpg"
                            alt="Women's Jacket"
                            class="related-image"
                        >
                    </div>

                    <div class="p-3">
                        <h3 class="fs-6 fw-semibold">
                            Women's Jacket
                        </h3>

                        <div class="price fs-5 mb-2">$39.99</div>

                        <a href="product_detail.html"
                           class="btn btn-sm btn-outline-primary w-100">
                            View Details
                        </a>
                    </div>

                </article>
            </div>

            <!-- Related Product 4 -->
            <div class="col-6 col-lg-3">
                <article class="related-card">

                    <div class="related-image-wrap">
                        <img
                            src="https://fakestoreapi.com/img/61IBBVJvSDL._AC_SY879_.jpg"
                            alt="Electronics Product"
                            class="related-image"
                        >
                    </div>

                    <div class="p-3">
                        <h3 class="fs-6 fw-semibold">
                            Electronics Product
                        </h3>

                        <div class="price fs-5 mb-2">$89.99</div>

                        <a href="product_detail.html"
                           class="btn btn-sm btn-outline-primary w-100">
                            View Details
                        </a>
                    </div>

                </article>
            </div>

        </div>

    </section>

</main>

<!-- Footer -->
<footer class="container text-center py-4 border-top small">
    © 2026 SW35 Store. All rights reserved.
</footer>

</body>
</html>