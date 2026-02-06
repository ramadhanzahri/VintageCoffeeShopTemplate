<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="breadcrumb">
    <div class="container">
        <a href="<?= site_url('/') ?>">Home</a>
        <span class="breadcrumb-separator">›</span>
        <span>tentang Kami</span>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="about-header">
            <h1 class="page-title">Tentang Vintage Coffee Shop</h1>
            <p class="page-subtitle">Perjalanan kami dalam dunia kopi sejak 1900</p>
        </div>

        <div class="about-content">
            <div class="about-image">
                <img src="<?= base_url('assets/img/beans-roasting.jpg') ?>" alt="Coffee Roasting">
            </div>

            <div class="about-text">
                <h2 class="content-title">Kisah Kami</h2>
                <p class="content-paragraph">
                    Vintage Coffee Shop dimulai dari passion sederhana: berbagi cita rasa kopi terbaik dengan cara yang paling autentik. Sejak 1985, kami telah berkomitmen untuk menyajikan pengalaman kopi yang tak terlupakan.
                </p>
                <p class="content-paragraph">
                    Setiap biji kopi kami dipilih langsung dari perkebunan terpilih di berbagai belahan dunia. Dari pegunungan Ethiopia hingga dataran tinggi Colombia, kami memastikan hanya kualitas terbaik yang sampai ke tangan Anda.
                </p>
            </div>
        </div>

        <div class="about-values">
            <h2 class="section-title">Nilai-Nilai Kami</h2>

            <div class="values-grid">
                <div class="value-item">
                    <h3 class="value-title">Kualitas Premium</h3>
                    <p class="value-desc">Kami tidak berkompromi dengan kualitas. Setiap batch kopi melalui quality control ketat untuk memastikan konsistensi rasa terbaik.</p>
                </div>

                <div class="value-item">
                    <h3 class="value-title">Roasting Tradisional</h3>
                    <p class="value-desc">Menggunakan metode roasting tradisional yang telah teruji puluhan tahun, menghasilkan profil rasa yang unik dan konsisten.</p>
                </div>

                <div class="value-item">
                    <h3 class="value-title">Sustainability</h3>
                    <p class="value-desc">Kami bekerja sama langsung dengan petani kopi untuk memastikan praktik yang berkelanjutan dan fair trade.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>