<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="breadcrumb">
    <div class="container">
        <a href="<?= site_url('/') ?>">Home</a>
        <span class="breadcrumb-separator">›</span>
        <span>Kontak</span>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contact-header">
            <h1 class="page-title">Hubungi Kami</h1>
            <p class="page-subtitle">Kami siap membantu Anda</p>
        </div>

        <div class="contact-layout">
            <div class="contact-form-wrapper">
                <h2 class="form-section-title">Kirim Pesan</h2>

                <form class="contact-form">
                    <div class="form-group">
                        <label for="contact-name" class="form-label">Nama</label>
                        <input type="text" id="contact-name" name="name" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label for="contact-email" class="form-label">Email</label>
                        <input type="email" id="contact-email" name="email" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label for="contact-subject" class="form-label">Subjek</label>
                        <input type="text" id="contact-subject" name="subject" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label for="contact-message" class="form-label">Pesan</label>
                        <textarea id="contact-message" name="message" class="form-textarea" rows="5" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-large">Kirim Pesan</button>
                </form>
            </div>

            <div class="contact-info-wrapper">
                <h2 class="form-section-title">Informasi Kontak</h2>

                <div class="contact-info-group">
                    <h3 class="contact-info-title">Alamat</h3>
                    <p class="contact-info-text">
                        Jl. Kopi Vintage No. 85<br>
                        Jakarta Selatan 12345<br>
                        Indonesia
                    </p>
                </div>

                <div class="contact-info-group">
                    <h3 class="contact-info-title">Telepon</h3>
                    <p class="contact-info-text">(021) 1234-5678</p>
                </div>

                <div class="contact-info-group">
                    <h3 class="contact-info-title">Email</h3>
                    <p class="contact-info-text">hello@vintagecoffee.com</p>
                </div>

                <div class="contact-info-group">
                    <h3 class="contact-info-title">Jam Operasional</h3>
                    <p class="contact-info-text">
                        Senin - Jumat: 08:00 - 20:00<br>
                        Sabtu - Minggu: 09:00 - 22:00
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>