<?php
    include 'products.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Catalog | SW35 Store</title>
    <script type="text/javascript" nonce="3f690851ad954b76b3e17bed1ac"
            src="//local.adguard.org?ts=1797905137476&amp;type=content-script&amp;dmn=chatgpt.com&amp;url=https%3A%2F%2Fchatgpt.com%2Fbackend-api%2Festuary%2Fcontent%3Fid%3Dfile_00000000ee80820784bf24b6ca14be3e%26fn%3Dindex%25289%2529.html%26cd%3Dattachment%26ts%3D499418%26p%3Dfs%26cid%3D1%26sig%3D0f51cf8890ede89c6a92e3db6a764bd4275ec683f12d43be562104d3d75f1655%26v%3D0&amp;app=com.google.Chrome&amp;css=2&amp;js=1&amp;rel=1&amp;rji=1&amp;sbe=1"></script>
    <script type="text/javascript" nonce="3f690851ad954b76b3e17bed1ac"
            src="//local.adguard.org?ts=1797905137476&amp;ust=AWNoYXRncHQuY29tABKfApFxlZX4gctrsfQQQKM.zzZ59D3qEY97K9Gn5ue_8A&amp;type=user-script"></script>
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

        .hero {
            background: linear-gradient(120deg, #eaf1ff, #f5f7ff);
            border: 1px solid #e4eaff;
        }

        .product-card {
            height: 100%;
            overflow: hidden;
            background: #fff;
            border: 1px solid #edf0f5;
            border-radius: 1rem;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 35px rgba(20, 35, 70, .09);
        }

        .product-image-wrap {
            height: 240px;
            display: grid;
            place-items: center;
            padding: 1.5rem;
            background: #fff;
        }

        .product-image {
            max-width: 65%;
            max-height: 100%;
            object-fit: contain;
        }

        .category-pill {
            font-size: .72rem;
            letter-spacing: .02em;
            text-transform: capitalize;
        }

        .product-title {
            min-height: 3rem;
            font-size: 1rem;
            line-height: 1.5;
        }

        .product-description {
            min-height: 4rem;
            color: var(--muted);
            font-size: .875rem;
            line-height: 1.55;
        }

        .price {
            color: var(--brand);
            font-size: 1.3rem;
            font-weight: 750;
        }

        .rating {
            color: #f59e0b;
            font-size: .9rem;
        }

        .btn-primary {
            background: var(--brand);
            border-color: var(--brand);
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
        <a class="navbar-brand fw-bold" href="#">
            <i class="bi bi-bag-check-fill brand-mark me-2"></i>SW35 Store
        </a>
        <span class="text-secondary small">Product Catalog</span>
    </div>
</nav>

<main class="container py-4 py-lg-5">

    <!-- Hero -->
    <section class="hero rounded-4 p-4 p-lg-5 mb-4">
        <span class="badge text-bg-primary mb-3">OUR COLLECTION</span>
        <h1 class="display-6 fw-bold mb-2">Find something you’ll love.</h1>
        <p class="text-secondary mb-0">
            Browse our products and discover your next favorite item.
        </p>
    </section>

    <!-- Static Search and Filter UI (visual only) -->
    <section class="row g-2 mb-4">
        <div class="col-lg-6">
            <div class="input-group">
          <span class="input-group-text bg-white">
            <i class="bi bi-search text-secondary"></i>
          </span>
                <input type="search" class="form-control" placeholder="Search products..." aria-label="Search products">
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <select class="form-select" aria-label="Category">
                <option selected>All categories</option>
                <option>Men's clothing</option>
                <option>Women's clothing</option>
                <option>Jewelery</option>
                <option>Electronics</option>
            </select>
        </div>

        <div class="col-6 col-lg-3">
            <select class="form-select" aria-label="Sort products">
                <option selected>Sort: Recommended</option>
                <option>Price: Low to high</option>
                <option>Price: High to low</option>
                <option>Top rated</option>
            </select>
        </div>
    </section>

    <!-- Product Catalog -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0">All Products</h2>
        <span class="small text-secondary"><?php echo count($products); ?> product</span>
    </div>

    <div class="row g-4">
        <!-- Product Cards -->
        <?php
        foreach ($products as $key => $value) {
            echo '
                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <article class="product-card">
                    <div class="product-image-wrap">
                        <img
                                class="product-image"
                                src="'.$value['image'].'"
                                alt="'.$value['title'].'"
                        >
                    </div>
    
                    <div class="p-3 pt-1">
                <span class="badge rounded-pill text-bg-light border category-pill mb-2">
                 '.$value['category'].'
                </span>
    
                        <h3 class="product-title fw-semibold">
                '.$value['title'].'
                </h3>
    
                        <p class="product-description">
                        '.$value['description'].'
                        </p>
   
    
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price">$'.$value['price'].'</span>
                            <a href="details.php?id='.$value['id'].'" class="btn btn-sm btn-outline-primary">
                                    View details <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </article>
                </div>
            ';
        }
        ?>
    </div>
</main>

<!-- Footer -->
<footer class="container text-center py-4 border-top small">
    © 2026 SW35 Store. All rights reserved.
</footer>

</body>
</html>
