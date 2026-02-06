<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="breadcrumb">
    <div class="container">
        <a href="<?= site_url('/') ?>">Home</a>
        <span class="breadcrumb-separator">›</span>
        <span>Katalog</span>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="catalog-header">
            <h1 class="page-title">Katalog Produk</h1>
            <p class="page-subtitle">Temukan kopi favorit Anda dari koleksi kami</p>
        </div>

        <div class="catalog-filter">
            <button class="filter-btn active">Semua</button>
            <button class="filter-btn">Espresso</button>
            <button class="filter-btn">Manual Brew</button>
            <button class="filter-btn">Cold Brew</button>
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
                            <span class="rating-star">★</span>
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

        <div class="pagination">
            <button class="pagination-btn" disabled>‹ Prev</button>
            <button class="pagination-btn active">1</button>
            <button class="pagination-btn">2</button>
            <button class="pagination-btn">3</button>
            <button class="pagination-btn">Next ›</button>
        </div>
    </div>
</section>

<?= $this->endSection() ?>