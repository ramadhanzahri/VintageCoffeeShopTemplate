<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="hero">
    <div class="hero-overlay"></div>
    <img src="<?= base_url('assets/img/hero-coffee.jpg') ?>" alt="Coffee Hero" class="hero-image">
    <div class="hero-content">
        <h1 class="hero-title">Rasakan Nostalgia</h1>
        <p class="hero-subtitle">Kopi premium pilihan dengan proses roasting tradisional</p>
        <a href="<?= site_url('/catalog') ?>" class="btn btn-primary">Jelajahi Koleksi</a>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Koleksi Pilihan Kami</h2>
            <p class="section-subtitle">Dipilih khusus dari perkebunan ternaik dunia</p>
        </div>

        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <?php if (in_array('best_seller', $product['tags'])): ?>
                        <span class="badge badge-bestseller">Best Seller</span>
                    <?php endif; ?>
                    <?php if (in_array('new', $product['tags'])): ?>
                        <span class="badge badge-new">New</span>
                    <?php endif; ?>

                    <img src="<?= base_url('assets/img/' . esc($product['image'])) ?>" alt="<?= esc($product['name']) ?>" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name"><?= esc($product['name']) ?></h3>
                        <p class="product-desc"><?= esc($product['short_desc']) ?></p>
                        <div class="product-rating">
                            <span class="rating-star">*</span>
                            <span class="rating-value"><?= esc($product['rating']) ?></span>
                        </div>
                        <div class="product-footer">
                            <span class="product-price">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                            <a href="<?= site_url('/product/' . esc($product['slug'])) ?>" class="btn btn-secondary">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="section-cta">
            <a href="<?= site_url('/catalog') ?>" class="btn btn-outline">Lihat Semua Produk</a>
        </div>
    </div>
</section>

<section class="section section-dark">
    <div class="container">
        <div class="feature-grid">
            <div class="feature-item">
                <div class="feature-icon">☕</div>
                <h3 class="feature-title">Premium Quality</h3>
                <p class="feature-desc">Biji kopi pilihan dari perkebunan terbaik</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🔥</div>
                <h3 class="feature-title">Tradisional Roasting</h3>
                <p class="feature-desc">Proses roasting dengan metode tradisional</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📦</div>
                <h3 class="feature-title">Fast Delivery</h3>
                <p class="feature-desc">Pengiriman cepat ke seluruh Indonesia</p>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>