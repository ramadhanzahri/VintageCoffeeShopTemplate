<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="breadcrumb">
    <div class="container">
        <a href="<?= site_url('/') ?>">Home</a>
        <span class="breadcrumb-separator">,</span>
        <a href="<?= site_url('/cart') ?>">Keranjang</a>
        <span class="breadcrumb-separator">›</span>
        <span>Checkout</span>
    </div>
</div>

<section class="section">
    <div class="container">
        <h1 class="page-title">Checkout</h1>

        <div class="checkout-layout">
            <div class="checkout-form">
                <form action="<?= site_url('/order-success') ?>" method="get">
                    <div class="form-section">
                        <h2 class="form-section-title">Informasi Pengiriman</h2>

                        <div class="form-group">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" id="name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="phone" class="form-label">No. Telepon</label>
                            <input type="tel" name="phone" id="phone" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="sddress" class="form-label">Alamat</label>
                            <textarea name="address" id="address" class="form-textarea" rows="3" required></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="city" class="form-label">Kota</label>
                                <input type="text" id="city" name="city" class="form-input" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="form-section-title">Metode Pembayaran</h2>

                        <div class="payment-methods">
                            <label class="payment-option">
                                <input type="radio" name="payment" value="transfer" checked>
                                <span class="payment-label">Transfer Bank</span>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment" value="ewallet">
                                <span class="payment-label">E-Wallet</span>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment" value="COD">
                                <span class="payment-label">COD (Cash on Delivery)</span>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-large btn-block">Proses Pesanan</button>
                </form>
            </div>

            <div class="checkout-summary">
                <h3 class="checkout-summary-title">Ringkasan Pesanan</h3>

                <div class="checkout-items">
                    <div class="checkout-item">
                        <span>Ethiopian Yirgacheffe x 2</span>
                        <span>Rp 250.000</span>
                    </div>
                    <div class="checkout-item">
                        <span>Colombian Supremo x 1</span>
                        <span>Rp 110.000</span>
                    </div>
                </div>
                <div></div>
                <div class="checkout-summary-divider"></div>
                <div class="checkout-summary-row">
                    <span>Subtotal</span>
                    <span>Rp 360.000</span>
                </div>
                <div class="checkout-summary-row">
                    <span>Ongkir</span>
                    <span>Rp 20.000</span>
                </div>
                <div class="checkout-summary-divider"></div>
                <div class="checkout-summary-row checkout-summary-total">
                    <span>Total</span>
                    <span>Rp 380.000</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>