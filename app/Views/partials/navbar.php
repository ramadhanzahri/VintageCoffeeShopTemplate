<header class="header">
    <nav class="navbar">
        <div class="container">
            <a href="<?= site_url('/') ?>" class="logo">
                <span class="logo-text">Vintage Coffee</span>
                <span class="logo-tagline">Since 1985</span>
            </a>

            <ul class="nav-menu">
                <li><a href="<?= site_url('/') ?>" class="nav-link nav-home">Home</a></li>
                <li><a href="<?= site_url('/catalog') ?>" class="nav-link nav-catalog">Katalog</a></li>
                <li><a href="<?= site_url('/about') ?>" class="nav-link nav-about">Tentang</a></li>
                <li><a href="<?= site_url('/blog') ?>" class="nav-link nav-blog">Blog</a></li>
                <li><a href="<?= site_url('/contact') ?>" class="nav-link nav-contact">Kontak</a></li>
                <li><a href="<?= site_url('/faq') ?>" class="nav-link nav-faq">FAQ</a></li>
            </ul>

            <a href="<?= site_url('/cart') ?>" class="cart-icon">
                <span class="cart-text">Keranjang</span>
                <span class="cart-count">2</span>
            </a>
        </div>
    </nav>
</header>