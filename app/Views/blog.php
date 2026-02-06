<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="breadcrumb">
    <div class="container">
        <a href="<?= site_url('/') ?>">Home</a>
        <span class="breadcrumb-separator">›</span>
        <span>Blog</span>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="blog-header">
            <h1 class="page-title">Blog Kopi</h1>
            <p class="page-subtitle">Tips, cerita, dan pengetahuan seputar dunia kopi</p>
        </div>

        <div class="blog-grid">
            <?php foreach ($articles as $article): ?>
                <article class="blog-card">
                    <img src="<?= base_url('assets/img/' . esc($article['cover_image'])) ?>" alt="<?= esc($article['title']) ?>" class="blog-image">

                    <div class="blog-content">
                        <time class="blog-date"><?= date('d F Y', strtotime($article['date'])) ?></time>
                        <h2 class="blog-title"><?= esc($article['title']) ?></h2>
                        <p class="blog-excerpt"><?= esc($article['excerpt']) ?></p>
                        <a href="#" class="blog-link">Baca Selengkapnya →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="pagination">
            <button class="pagination-btn" disabled>‹ Prev</button>
            <button class="pagination-btn active">1</button>
            <button class="pagination-btn">2</button>
            <button class="pagination-btn">Next ›</button>
        </div>
    </div>
</section>

<?= $this->endSection() ?>