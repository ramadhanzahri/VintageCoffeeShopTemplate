<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="breadcrumb">
    <div class="container">
        <a href="<?= site_url('/') ?>">Home</a>
        <span class="breadcrumb-separator">›</span>
        <span>Keranjang</span>
    </div>
</div>

<section class="section">
    <div class="container">
        <h1 class="page-title">Keranjang Belanja</h1>

        <?php if (!empty($cart_items)): ?>
            <div class="cart-layout">
                <div class="cart-items">
                    <?php
                    $subtotal = 0;
                    foreach ($cart_items as $item):
                        $item_total = $item['product']['price'] * $item['quantity'];
                        $subtotal += $item_total; ?>
                        <div class="cart-item">
                            <img class="cart-item-image" src="<?= base_url('assets/img/' . esc($item['product']['image'])) ?>" alt="<?= esc($item['product']['name']) ?>">
                            <div class="cart-item-info">
                                <h3 class="cart-item-name"><?= esc($item['product']['name']) ?></h3>
                                <p class="cart-item-grind">Grind: <?= esc($item['grind']) ?></p>
                                <p class="cart-item-price">Rp <?= number_format($item['product']['price'], 0, ',', '.') ?></p>
                            </div>

                            <div class="cart-item-quantity">
                                <button class="qty-btn">-</button>
                                <span class="qty-display"><?= esc($item['quantity']) ?></span>
                                <button class="qty-btn">+</button>
                            </div>

                            <div class="cart-item-total">
                                <p class="cart-item-total-price">Rp <?= number_format($item_total, 0, ',', '.') ?></p>
                                <button class="cart-item-remove">Hapus</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <h3 class="cart-summary-title">Ringkasan Belanja</h3>
                    <div class="cart-summary-row">
                        <span>Subtotal</span>
                        <span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                    </div>

                    <div class="cart-summary-row">
                        <span>Ongkir</span>
                        <span>Rp 20.000</span>
                    </div>

                    <div class="cart-summary-divider"></div>

                    <div class="cart-summary-row cart-summary-total">
                        <span>TOtal</span>
                        <span>Rp <?= number_format($subtotal + 20000, 0, ',', '.') ?></span>
                    </div>

                    <a href="<?= site_url('/checkout') ?>" class="btn btn-primary btn-block">Lanjut ke Checkout</a>
                    <a href="<?= site_url('/catalog') ?>" class="btn btn-outline btn-block">Lanjut Belanja</a>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">🛒</div>
                <h2 class="empty-title">Keranjang Kosong</h2>
                <p class="empty-desc">Belum ada produk dalam keranjang Anda</p>
                <a href="<?= site_url('/catalog') ?>" class="btn btn-primary">Mulai Belanja</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>