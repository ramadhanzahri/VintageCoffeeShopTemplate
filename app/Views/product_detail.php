<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="breadcrumb">
    <div class="container">
        <a href="<?= site_url('/') ?>">Home</a>
        <span class="breadcrumb-separator">›</span>
        <a href="<?= site_url('/catalog') ?>">Katalog</a>
        <span class="breadcrumb-separator">›</span>
        <span><?= esc($product['name']) ?></span>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="product-detail-grid">
            <div class="product-detail-image">
                <img src="<?= base_url('assets/img/' . esc($product['image'])) ?>" alt="<?= esc($product['name']) ?>">
            </div>

            <div class="product-detail-info">
                <h1 class="product-detail-title"><?= esc($product['name']) ?></h1>

                <div class="product-detail-rating">
                    <span class="rating-star">★</span>
                    <span class="rating-value"><?= esc($product['rating']) ?></span>
                    <span class="rating-count">(128 reviews)</span>
                </div>

                <p class="product-detail-price">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>

                <p class="product-detail-desc"><?= esc($product['long_desc']) ?></p>

                <div class="product-options">
                    <div class="option-group">
                        <label class="option-label">Grind Size</label>
                        <select class="option-select">
                            <option>Whole Beans</option>
                            <option>Coarse (French Press)</option>
                            <option>Medium (V60, Chemex)</option>
                            <option>Fine (Espresso)</option>
                        </select>
                    </div>

                    <div class="option-group">
                        <label class="option-label">Berat</label>
                        <select class="option-select">
                            <option>250 gram</option>
                            <option>500 gram</option>
                            <option>1 kg</option>
                        </select>
                    </div>

                    <div class="option-group">
                        <label class="option-label">Jumlah</label>
                        <div class="quantity-control">
                            <button class="qty-btn">-</button>
                            <input type="number" class="qty-input" value="1" min="1">
                            <button class="qty-btn">+</button>
                        </div>
                    </div>
                </div>

                <div class="product-actions">
                    <button class="btn btn-primary btn-large">Tambah ke Keranjang</button>
                    <button class="btn btn-outline btn-large">Beli Sekarang</button>
                </div>

                <div class="product-meta">
                    <p><strong>Kategori:</strong> <?= esc(ucfirst($product['category'])) ?></p>
                    <p><strong>SKU:</strong> COF-<?= str_pad($product['id'], 4, '0', STR_PAD_LEFT) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>