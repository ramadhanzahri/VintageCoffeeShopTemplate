<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="section">
    <div class="container">
        <div class="success-box">
            <div class="success-icon">✓</div>
            <h1 class="success-title">Pesanan Berhasil!</h1>
            <p class="success-subtitle">Terima kasih atas pesanan Anda</p>

            <div class="order-info">
                <div class="order-info-row">
                    <span class="order-info-label">No. Pesanan:</span>
                    <span class="order-info-value"><?= esc($order_number) ?></span>
                </div>
                <div class="order-info-row">
                    <span class="order-info-label">Total:</span>
                    <span class="order-info-value">Rp 380.000</span>
                </div>
                <div class="order-info-row">
                    <span class="order-info-label">Metode Pembayaran:</span>
                    <span class="order-info-value">Transfer Bank</span>
                </div>
            </div>

            <div class="alert alert-info">
                <p><strong>Instruksi Pembayaran:</strong></p>
                <p>Silakan transfer ke rekening berikut:</p>
                <p>Bank BCA: 1234567890 a.n. Vintage Coffee Shop</p>
                <p>Konfirmasi pembayaran akan dikirim ke email Anda.</p>
            </div>

            <div class="success-actions">
                <a href="<?= site_url('/') ?>" class="btn btn-primary">Kembali ke Home</a>
                <a href="<?= site_url('/catalog') ?>" class="btn btn-outline">Lanjut Belanja</a>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>