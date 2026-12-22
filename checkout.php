<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | SW35 Store</title>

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

        .checkout-card,
        .summary-card {
            background: #fff;
            border: 1px solid #edf0f5;
            border-radius: 1rem;
        }

        .section-title {
            font-size: 1.05rem;
            font-weight: 700;
        }

        .form-label {
            font-size: .875rem;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            padding: .7rem .85rem;
            border-color: #e2e8f0;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .1);
        }

        .payment-option {
            border: 1px solid #e5e7eb;
            border-radius: .75rem;
            padding: 1rem;
            cursor: pointer;
            transition: border-color .2s ease, background .2s ease;
        }

        .payment-option:hover {
            border-color: var(--brand);
            background: #f8faff;
        }

        .payment-icon {
            font-size: 1.5rem;
            color: var(--brand);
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

        .order-product {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin-bottom: 1rem;
        }

        .order-product img {
            width: 55px;
            height: 55px;
            padding: 5px;
            object-fit: contain;
            border: 1px solid #edf0f5;
            border-radius: .5rem;
        }

        .product-name {
            font-size: .8rem;
            font-weight: 600;
        }

        .product-quantity {
            color: var(--muted);
            font-size: .75rem;
        }

        .btn-primary {
            background: var(--brand);
            border-color: var(--brand);
        }

        .btn-primary:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
        }

        footer {
            color: #7b8495;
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

        <a href="cart.html" class="text-secondary text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Cart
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

            <li class="breadcrumb-item">
                <a href="cart.html" class="text-decoration-none">Cart</a>
            </li>

            <li class="breadcrumb-item active">Checkout</li>
        </ol>
    </nav>

    <!-- Heading -->
    <div class="mb-4">
        <h1 class="page-title h3 mb-1">Checkout</h1>

        <p class="text-secondary small mb-0">
            Complete your information to place your order.
        </p>
    </div>

    <div class="row g-4">

        <!-- Checkout Form -->
        <div class="col-lg-8">

            <form action="process_order.php" method="POST">

                <!-- Customer Information -->
                <section class="checkout-card p-4 mb-4">

                    <h2 class="section-title mb-4">
                        <i class="bi bi-person-circle text-primary me-2"></i>
                        Customer Information
                    </h2>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">First Name</label>

                            <input
                                type="text"
                                name="first_name"
                                class="form-control"
                                placeholder="Enter first name"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>

                            <input
                                type="text"
                                name="last_name"
                                class="form-control"
                                placeholder="Enter last name"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="example@email.com"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>

                            <input
                                type="tel"
                                name="phone"
                                class="form-control"
                                placeholder="012 345 678"
                                required
                            >
                        </div>

                    </div>

                </section>

                <!-- Shipping Address -->
                <section class="checkout-card p-4 mb-4">

                    <h2 class="section-title mb-4">
                        <i class="bi bi-geo-alt text-primary me-2"></i>
                        Shipping Address
                    </h2>

                    <div class="row g-3">

                        <div class="col-12">
                            <label class="form-label">Street Address</label>

                            <input
                                type="text"
                                name="address"
                                class="form-control"
                                placeholder="House number, street name"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">City / Province</label>

                            <select name="city" class="form-select" required>
                                <option value="">Select city / province</option>
                                <option>Phnom Penh</option>
                                <option>Siem Reap</option>
                                <option>Battambang</option>
                                <option>Kampong Cham</option>
                                <option>Kandal</option>
                                <option>Preah Sihanouk</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Postal Code</label>

                            <input
                                type="text"
                                name="postal_code"
                                class="form-control"
                                placeholder="Postal code"
                            >
                        </div>

                        <div class="col-12">
                            <label class="form-label">Order Notes (Optional)</label>

                            <textarea
                                name="notes"
                                class="form-control"
                                rows="3"
                                placeholder="Notes about your order or delivery..."
                            ></textarea>
                        </div>

                    </div>

                </section>

                <!-- Payment Method -->
                <section class="checkout-card p-4 mb-4">

                    <h2 class="section-title mb-4">
                        <i class="bi bi-credit-card text-primary me-2"></i>
                        Payment Method
                    </h2>

                    <div class="d-flex flex-column gap-3">

                        <!-- Cash on Delivery -->
                        <label class="payment-option d-flex align-items-center gap-3">

                            <input
                                type="radio"
                                name="payment_method"
                                value="cod"
                                checked
                                required
                            >

                            <i class="bi bi-cash-coin payment-icon"></i>

                            <div>
                                <div class="fw-semibold">Cash on Delivery</div>

                                <small class="text-secondary">
                                    Pay when your order arrives.
                                </small>
                            </div>

                        </label>

                        <!-- Bank Transfer -->
                        <label class="payment-option d-flex align-items-center gap-3">

                            <input
                                type="radio"
                                name="payment_method"
                                value="bank_transfer"
                            >

                            <i class="bi bi-bank payment-icon"></i>

                            <div>
                                <div class="fw-semibold">Bank Transfer</div>

                                <small class="text-secondary">
                                    Transfer money to our bank account.
                                </small>
                            </div>

                        </label>

                        <!-- KHQR -->
                        <label class="payment-option d-flex align-items-center gap-3">

                            <input
                                type="radio"
                                name="payment_method"
                                value="khqr"
                            >

                            <i class="bi bi-qr-code payment-icon"></i>

                            <div>
                                <div class="fw-semibold">KHQR Payment</div>

                                <small class="text-secondary">
                                    Pay using a supported Cambodian banking app.
                                </small>
                            </div>

                        </label>

                    </div>

                </section>

                <!-- Place Order -->
                <div class="d-flex flex-wrap justify-content-between gap-3">

                    <a href="cart.html" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>
                        Back to Cart
                    </a>

                    <button type="submit" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-check-circle me-2"></i>
                        Place Order
                    </button>

                </div>

            </form>

        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">

            <section class="summary-card checkout-card p-4">

                <h2 class="h5 fw-bold mb-4">
                    Your Order
                </h2>

                <!-- Product 1 -->
                <div class="order-product">

                    <img
                        src="https://fakestoreapi.com/img/81fPKd-2AYL._AC_SL1500_.jpg"
                        alt="Backpack"
                    >

                    <div class="flex-grow-1">
                        <div class="product-name">
                            Fjallraven Backpack
                        </div>

                        <div class="product-quantity">Qty: 1</div>
                    </div>

                    <span class="small fw-semibold">$109.95</span>

                </div>

                <!-- Product 2 -->
                <div class="order-product">

                    <img
                        src="https://fakestoreapi.com/img/71li-ujtlUL._AC_UX679_.jpg"
                        alt="T-Shirt"
                    >

                    <div class="flex-grow-1">
                        <div class="product-name">
                            Mens Casual T-Shirt
                        </div>

                        <div class="product-quantity">Qty: 2</div>
                    </div>

                    <span class="small fw-semibold">$44.60</span>

                </div>

                <!-- Product 3 -->
                <div class="order-product">

                    <img
                        src="https://fakestoreapi.com/img/71YXzeOuslL._AC_UY879_.jpg"
                        alt="Jacket"
                    >

                    <div class="flex-grow-1">
                        <div class="product-name">
                            Women's Casual Jacket
                        </div>

                        <div class="product-quantity">Qty: 1</div>
                    </div>

                    <span class="small fw-semibold">$55.99</span>

                </div>

                <hr>

                <!-- Summary -->
                <div class="summary-row">
                    <span>Subtotal</span>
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

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="summary-total">Total</span>
                    <span class="summary-total text-primary">$231.59</span>
                </div>

                <div class="alert alert-light border small mb-0">
                    <i class="bi bi-shield-check text-success me-2"></i>
                    Your information is protected.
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
