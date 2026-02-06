<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="breadcrumb">
    <div class="container">
        <a href="<?= site_url('/') ?>">Home</a>
        <span class="breadcrumb-separator">›</span>
        <span>FAQ</span>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="faq-header">
            <h1 class="page-title">Frequently Asked Question</h1>
            <p class="page-subtitle">Pertanyaan yang sering diajukan</p>
        </div>

        <div class="faq-list">
            <?php foreach ($faqs as $index => $faq): ?>
                <div class="faq-item">
                    <h3 class="faq-question"><?= esc($faq['question']) ?></h3>
                    <p class="faq-answer"><?= esc($faq['answer']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="faq-cta">
            <h2 class="faq-cta-title">Masih Ada Pertanyaan?</h2>
            <p class="faq-cta-text">Jangan ragu untuk menghubungi kami</p>
            <a href="<?= site_url('/contact') ?>" class="btn btn-ptimary">Hubungi Kami</a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>