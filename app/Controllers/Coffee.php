<?php

namespace App\Controllers;

class Coffee extends BaseController
{
    private function getProducts()
    {
        return [
            [
                'id' => 1,
                'slug' => 'ethiopian-yirgacheffe',
                'name' => 'Ethiopian Yirgacheffe',
                'price' => 125000,
                'short_desc' => 'Floral dan citrus dengan body ringan',
                'long_desc' => 'Kopi premium dari Yirgacheffe, Ethiopia dengan karakter floral dan citrus yang khas. Proses washed menghasilkan kejernihan rasa yang luar biasa.',
                'image' => 'product-1.jpg',
                'rating' => 4.8,
                'tags' => ['best_seller'],
                'category' => 'manual'
            ],
            [
                'id' => 2,
                'slug' => 'sumatran-mandheling',
                'name' => 'Sumatran Mandheling',
                'price' => 95000,
                'short_desc' => 'Earthy dan herbal dengan body kuat',
                'long_desc' => 'Kopi khas Sumatera dengan karakter earthy dan herbal yang kuat. Cocok untuk espresso maupun manual brewing.',
                'image' => 'product-2.jpg',
                'rating' => 4.6,
                'tags' => ['new'],
                'category' => 'espresso'
            ],
            [
                'id' => 3,
                'slug' => 'colombian-supremo',
                'name' => 'Colombian Supremo',
                'price' => 110000,
                'short_desc' => 'Nutty dan chocolate dengan sweetness tinggi',
                'long_desc' => 'Grade tertinggi dari kopi Colombia dengan karakter nutty dan chocolate yang seimbang. Medium roast yang versatile.',
                'image' => 'product-3.jpg',
                'rating' => 4.7,
                'tags' => ['best_seller'],
                'category' => 'espresso'
            ],
            [
                'id' => 4,
                'slug' => 'cold-brew-blend',
                'name' => 'Cold Brew Blend',
                'price' => 85000,
                'short_desc' => 'Smooth dan sweet khusus untuk cold brew',
                'long_desc' => 'Blend khusus untuk cold brew dengan karakter smooth dan sweet. Menghasilkan minuman yang refreshing tanpa rasa asam berlebih.',
                'image' => 'product-4.jpg',
                'rating' => 4.5,
                'tags' => ['new'],
                'category' => 'cold brew'
            ],
        ];
    }

    private function getArticles()
    {
        return [
            [
                'id' => 1,
                'slug' => 'panduan-brewing-v60',
                'title' => 'Panduan Lengkap Brewing dengan V60',
                'excerpt' => 'Pelajari teknik brewing V60 yang benar untuk menghasilkan secangkir kopi yang sempurna',
                'date' => '2026-01-15',
                'cover_image' => 'product-1.jpg'
            ],
            [
                'id' => 2,
                'slug' => 'sejarah-kopi-ethiopia',
                'title' => 'Sejarah Kopi Ethiopia: Asal Mula Kopi Dunia',
                'excerpt' => 'Menyelami asal usul kopi dari tanah Ethiopia dan bagaimana menyebar ke seluruh dunia',
                'date' => '2026-01-10',
                'cover_image' => 'beans-roasting.jpg'
            ],
            [
                'id' => 3,
                'slug' => 'roasting-profile',
                'title' => 'Memahami Roasting Profile untuk Pemula',
                'excerpt' => 'Kenali perbedaan light, medium, dan dark roast serta pengaruhnya terhadap rasa',
                'date' => '2026-01-05',
                'cover_image' => 'product-3.jpg'
            ],
        ];
    }

    private function getFaqs()
    {
        return [
            [
                'question' => 'Bagaimana cara menyimpan kopi agar tetap segar?',
                'answer' => 'Simpan kopi dalam wadah kedap udara, di tempat sejuk dan kering, terhindar dari cahaya langsung. Hindari menyimpan di kulkas karena dapat menyerap aroma makanan lain.'
            ],
            [
                'question' => 'Berapa lama kopi roasted bisa bertahan?',
                'answer' => 'Kopi roasted terbaik dikonsumsi dalam 2-4 minggu setelah tanggal roasting. Setelah itu, rasa akan mulai menurun meskipun masih aman dikonsumsi.'
            ],
            [
                'question' => 'Apa perbedaan arabica dan robusta?',
                'answer' => 'Arabica memiliki rasa yang lebih kompleks dan asam yang lebih tinggi dengan kandungan kafein lebih rendah. Robusta memiliki rasa yang lebih kuat, pahit, dengan kandungan kafein lebih tinggi.'
            ],
            [
                'question' => 'Apakah ada minimum order?',
                'answer' => 'Tidak ada minimum order. Anda bisa membeli mulai dari 1 pack (250gram) sesuai kebutuhan.'
            ],
            [
                'question' => 'Apakah bisa request grind size?',
                'answer' => 'Ya, kami menyediakan pilihan grind size sesuai metode brewing Anda: coarse, medium, fine, atau whole beans.'
            ],
        ];
    }

    public function index()
    {
        $data = [
            'title' => 'Home',
            'products' => array_slice($this->getProducts(), 0, 4),
        ];
        return view('home', $data);
    }

    public function catalog()
    {
        $data = [
            'title' => 'Katalog Produk',
            'products' => $this->getProducts(),
        ];
        return view('catalog', $data);
    }

    public function productDetail($slug)
    {
        $products = $this->getProducts();
        $product = null;

        foreach ($products as $p) {
            if ($p['slug'] === $slug) {
                $product = $p;
                break;
            }
        }

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => $product['name'],
            'product' => $product,
        ];
        return view('product_detail', $data);
    }

    public function cart()
    {
        $cartItems = [
            [
                'product' => $this->getProducts()[0],
                'quantity' => 2,
                'grind' => 'Medium',
            ],
            [
                'product' => $this->getProducts()[2],
                'quantity' => 1,
                'grind' => 'Whole Beans',
            ],
        ];

        $data = [
            'title' => 'Keranjang Belanja',
            'cart_items' => $cartItems,
        ];
        return view('cart', $data);
    }

    public function checkout()
    {
        $data = [
            'title' => 'Checkout',
        ];
        return view('checkout', $data);
    }

    public function orderSuccess()
    {
        $data = [
            'title' => 'Pesanan Berhasil',
            'order_number' => 'ORD-' . date('Ymd') . '-001',
        ];
        return view('order_success', $data);
    }

    public function about()
    {
        $data = [
            'title' => 'Tentang Kami',
        ];
        return view('about', $data);
    }

    public function contact()
    {
        $data = [
            'title' => 'Kontak',
        ];
        return view('contact', $data);
    }

    public function blog()
    {
        $data = [
            'title' => 'Blog',
            'articles' => $this->getArticles(),
        ];
        return view('blog', $data);
    }

    public function faq()
    {
        $data = [
            'title' => 'FAQ',
            'faqs' => $this->getFaqs(),
        ];
        return view('faq', $data);
    }
}
