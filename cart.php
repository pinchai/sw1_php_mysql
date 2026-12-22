<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shopping Cart | SW35 Store</title>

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

        .page-title {
            font-weight: 750;
        }

        .cart-card,
        .summary-card {
            background: #fff;
            border: 1px solid #edf0f5;
            border-radius: 1rem;
        }

        .cart-item {
            padding: 1.25rem 0;
            border-bottom: 1px solid #edf0f5;
        }

        .cart-item:last-child {
            border-bottom: 0;
        }

        .product-image-wrap {
            width: 110px;
            height: 110px;
            display: grid;
            place-items: center;
            padding: 10px;
            background: #fff;
            border: 1px solid #edf0f5;
            border-radius: .75rem;
        }

        .product-image {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .product-title {
            font-size: .95rem;
            font-weight: 650;
            line-height: 1.5;
        }

        .category {
            color: var(--muted);
            font-size: .8rem;
            text-transform: capitalize;
        }

        .price {
            color: var(--brand);
            font-size: 1.1rem;
            font-weight: 750;
        }

        .quantity-input {
            width: 55px;
            text-align: center;
        }

        .summary-card {
            position: sticky;
            top: 1rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            color: var(--muted);
            font-size: .9rem;
        }

        .summary-total {
            color: var(--ink);
            font-size: 1.2rem;
            font-weight: 750;
        }

        .btn-primary {
            background: var(--brand);
            border-color: var(--brand);
        }

        .btn-primary:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
        }

        .empty-cart {
            padding: 4rem 1rem;
            text-align: center;
        }

        .empty-cart-icon {
            font-size: 4rem;
            color: #cbd5e1;
        }

        footer {
            color: #7b8495;
        }

        @media (max-width: 575px) {
            .product-image-wrap {
                width: 85px;
                height: 85px;
            }

            .cart-item {
                padding: 1rem 0;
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

        <a href="index.html" class="text-secondary text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i>
            Continue Shopping
        </a>

    </div>
</nav>

<main class="container py-4 py-lg-5">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item">
                <a href="index.html" class="text-decoration-none">Home</a>
            </li>
            <li class="breadcrumb-item active">Shopping Cart</li>
        </ol>
    </nav>

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="page-title h3 mb-1">Shopping Cart</h1>
            <p class="text-secondary small mb-0">
                Review your items before checkout.
            </p>
        </div>

        <span class="badge text-bg-primary rounded-pill">
                3 Items
            </span>
    </div>

    <div class="row g-4">

        <!-- Cart Items -->
        <div class="col-lg-8">

            <section class="cart-card p-3 p-lg-4">

                <!-- Cart Item 1 -->
                <div class="cart-item">

                    <div class="row align-items-center g-3">

                        <div class="col-auto">
                            <div class="product-image-wrap">
                                <img
                                    src="https://fakestoreapi.com/img/81fPKd-2AYL._AC_SL1500_.jpg"
                                    alt="Fjallraven Backpack"
                                    class="product-image"
                                >
                            </div>
                        </div>

                        <div class="col">
                            <span class="category">Men's Clothing</span>

                            <h3 class="product-title mt-1 mb-2">
                                Fjallraven - Foldsack No. 1 Backpack
                            </h3>

                            <span class="price">$109.95</span>
                        </div>

                        <div class="col-12 col-sm-auto">

                            <div class="d-flex align-items-center gap-2">

                                <div class="input-group input-group-sm" style="width: 125px;">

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

                                <button class="btn btn-sm btn-outline-danger" title="Remove item">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Cart Item 2 -->
                <div class="cart-item">

                    <div class="row align-items-center g-3">

                        <div class="col-auto">
                            <div class="product-image-wrap">
                                <img
                                    src="https://fakestoreapi.com/img/71li-ujtlUL._AC_UX679_.jpg"
                                    alt="Mens Casual T-Shirt"
                                    class="product-image"
                                >
                            </div>
                        </div>

                        <div class="col">

                            <span class="category">Men's Clothing</span>

                            <h3 class="product-title mt-1 mb-2">
                                Mens Casual Premium T-Shirt
                            </h3>

                            <span class="price">$22.30</span>

                        </div>

                        <div class="col-12 col-sm-auto">

                            <div class="d-flex align-items-center gap-2">

                                <div class="input-group input-group-sm" style="width: 125px;">

                                    <button class="btn btn-outline-secondary" type="button">
                                        <i class="bi bi-dash"></i>
                                    </button>

                                    <input
                                        type="number"
                                        class="form-control quantity-input"
                                        value="2"
                                        min="1"
                                    >

                                    <button class="btn btn-outline-secondary" type="button">
                                        <i class="bi bi-plus"></i>
                                    </button>

                                </div>

                                <button class="btn btn-sm btn-outline-danger" title="Remove item">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Cart Item 3 -->
                <div class="cart-item">

                    <div class="row align-items-center g-3">

                        <div class="col-auto">
                            <div class="product-image-wrap">
                                <img
                                    src="https://fakestoreapi.com/img/71YXzeOuslL._AC_UY879_.jpg"
                                    alt="Casual Jacket"
                                    class="product-image"
                                >
                            </div>
                        </div>

                        <div class="col">

                            <span class="category">Women's Clothing</span>

                            <h3 class="product-title mt-1 mb-2">
                                Women's Casual Jacket
                            </h3>

                            <span class="price">$55.99</span>

                        </div>

                        <div class="col-12 col-sm-auto">

                            <div class="d-flex align-items-center gap-2">

                                <div class="input-group input-group-sm" style="width: 125px;">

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

                                <button class="btn btn-sm btn-outline-danger" title="Remove item">
                                    <i class="bi bi-trash"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Continue Shopping -->
                <div class="pt-4">

                    <a href="index.html" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-2"></i>
                        Continue Shopping
                    </a>

                </div>

            </section>

        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">

            <section class="summary-card p-4">

                <h2 class="h5 fw-bold mb-4">
                    Order Summary
                </h2>

                <div class="summary-row">
                    <span>Subtotal (4 items)</span>
                    <span>$210.54</span>
                </div>

                <div class="summary-row">
                    <span>Shipping</span>
                    <span class="text-success fw-semibold">Free</span>
                </div>

                <div class="summary-row">
                    <span>Discount</span>
                    <span>$0.00</span>
                </div>

                <div class="summary-row">
                    <span>Tax (10%)</span>
                    <span>$21.05</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="summary-total">Total</span>
                    <span class="summary-total text-primary">$231.59</span>
                </div>

                <!-- Promo Code -->
                <div class="mb-4">

                    <label class="form-label small fw-semibold">
                        Promo Code
                    </label>

                    <div class="input-group">
                        <input
                            type="text"
                            class="form-control"
                            placeholder="Enter promo code"
                        >

                        <button class="btn btn-outline-primary" type="button">
                            Apply
                        </button>
                    </div>

                </div>

                <!-- Checkout -->
                <a href="checkout.html" class="btn btn-primary btn-lg w-100">
                    Proceed to Checkout
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

                <div class="text-center mt-3">
                        <span class="small text-secondary">
                            <i class="bi bi-shield-lock me-1"></i>
                            Secure checkout
                        </span>
                </div>

            </section>

        </div>

    </div>

</main>

<!-- Footer -->
<footer class="container text-center py-4 border-top small">
    © 2026 SW35 Store. All rights reserved.
</footer>

</body>
</html>