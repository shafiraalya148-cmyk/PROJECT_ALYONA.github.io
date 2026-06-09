<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alyona - Toko Buku & Imajinasi</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar">
        <div class="nav-left">
            <a href="#" class="logo-container">
                <img src="ALYONA.png" alt="Alyona Logo" class="logo-img">
            </a>
            
            <div class="dropdown">
                <button onclick="toggleKategori()" class="dropbtn">
                    Kategori <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div id="menuKategori" class="dropdown-content">
                    <a href="javascript:void(0)" onclick="filterKategori('Teknologi')">Teknologi</a>
                    <a href="javascript:void(0)" onclick="filterKategori('Bisnis')">Bisnis</a>
                    <a href="javascript:void(0)" onclick="filterKategori('Novel')">Novel</a>
                    <a href="javascript:void(0)" onclick="filterKategori('Self Development')">Self Development</a>
                </div>
            </div>

            <a href="javascript:void(0)" onclick="filterKategori('Semua')" class="nav-link">Home</a>
            <a href="javascript:void(0)" onclick="filterBestSeller()" class="nav-link">Best Seller</a>
        </div>

        <div class="nav-center">
            <div class="search-container">
                <input type="text" placeholder="Cari Judul Buku atau Penulis...">
                <i class="fa-solid fa-magnifying-glass search-icon"></i>
            </div>
        </div>

        <div class="nav-right">
            <a href="#" class="icon-link" title="Keranjang" onclick="openCart(); return false;">
                <i class="fa-solid fa-cart-shopping"></i>
                <span id="cartCount">0</span>
            </a>
            
            <div id="userSection" style="display: flex; align-items: center; gap: 10px;">
                <a href="#" class="icon-link" id="userDisplay" title="Akun" onclick="openLogin(); return false;">
                    <i class="fa-solid fa-user"></i>
                </a>
                <button id="btnSignOut" onclick="logout()" style="display:none; background:none; border:none; color:#ff6b6b; cursor:pointer; font-size: 14px;" title="Keluar">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </div>
        </div>
    </nav>

    <header class="hero">
        <div class="hero-overlay">
            <h1>Every book holds a little magic waiting to be discovered.</h1>
            <p>Ruang baca digital dengan koleksi pilihan terbaik untuk imajinasimu.</p>
        </div>
    </header>

    <main class="section">
        <h2 id="sectionTitle">Semua Koleksi</h2>
        <div class="book-grid" id="bookDisplay">
            
            <article class="book" data-category="Novel">
                <img src="seporsi mie ayam sebelum mati.jpg" alt="Seporsi Mie Ayam">
                <div class="book-info">
                    <h3>Seporsi Mie Ayam Sebelum Mati</h3>
                    <p class="price">Rp 95.000</p>
                    <button class="btn-add" onclick="addCart('Seporsi Mie Ayam Sebelum Mati', 95000)">Tambah</button>
                </div>
            </article>

             <article class="book" data-category="Novel">
                <img src="Filosofi Teras.jpg" alt="Filosofi Teras">
                <div class="book-info">
                    <h3>Filosofi Teras</h3>
                    <p class="price">Rp 99.000</p>
                    <button class="btn-add" onclick="addCart('Filosofi Teras', 99000)">Tambah</button>
                </div>
            </article>


            <article class="book" data-category="Novel">
                <img src="merindu cahaya de amstel.jpg" alt="Merindu Cahaya De Amstel">
                <div class="book-info">
                    <h3>Merindu Cahaya De Amstel</h3>
                    <p class="price">Rp 90.000</p>
                    <button class="btn-add" onclick="addCart('Merindu Cahaya De Amstel', 90000)">Tambah</button>
                </div>
            </article>

            <article class="book" data-category="Novel">
                <img src="laut bercerita.jpg" alt="Laut Bercerita">
                <div class="book-info">
                    <h3>Laut Bercerita</h3>
                    <p class="price">Rp 85.000</p>
                    <button class="btn-add" onclick="addCart('Laut Bercerita', 85000)">Tambah</button>
                </div>
            </article>

            <article class="book" data-category="Teknologi">
                <img src="pengolahan sinyal digital.jpg" alt="Pengolahan Sinyal Digital">
                <div class="book-info">
                    <h3>Pengolahan Sinyal Digital</h3>
                    <p class="price">Rp 95.000</p>
                    <button class="btn-add" onclick="addCart('Pengolahan Sinyal Digital', 95000)">Tambah</button>
                </div>
            </article>

            <article class="book" data-category="Teknologi">
                <img src="Algortima pemograman.jpg" alt="Algoritma Pemrograman">
                <div class="book-info">
                    <h3>Algoritma Pemrograman</h3>
                    <p class="price">Rp 105.000</p>
                    <button class="btn-add" onclick="addCart('Algoritma Pemrograman', 105000)">Tambah</button>
                </div>
            </article>

            <article class="book" data-category="Bisnis">
                <img src="Manajemen Basis Data.jpg" alt="Manajemen Basis Data">
                <div class="book-info">
                    <h3>Manajemen Basis Data</h3>
                    <p class="price">Rp 95.000</p>
                    <button class="btn-add" onclick="addCart('Manajemen Basis Data', 95000)">Tambah</button>
                </div>
            </article>

            <article class="book" data-category="Bisnis">
                <img src="Perkembangan Digital Trading dan Ekosistemnya di Indonesia Membangun Optimisme Ekonomi Melalui Akselerasi Digital.jpg" alt="Digital Trading">
                <div class="book-info">
                    <h3>Digital Trading di Indonesia</h3>
                    <p class="price">Rp 85.000</p>
                    <button class="btn-add" onclick="addCart('Digital Trading Indonesia', 85000)">Tambah</button>
                </div>
            </article>

            <article class="book" data-category="Self Development">
                <img src="Menulis Membaca Kehidupan.jpg" alt="Menulis Membaca Kehidupan">
                <div class="book-info">
                    <h3>Menulis Membaca Kehidupan</h3>
                    <p class="price">Rp 80.000</p>
                    <button class="btn-add" onclick="addCart('Menulis Membaca Kehidupan', 80000)">Tambah</button>
                </div>
            </article>

            <article class="book" data-category="Self Development">
                <img src="Temukan Potensi Dirimu Motivasi dan Pengembangan Diri Anak Muda.jpg" alt="Temukan Potensi Dirimu">
                <div class="book-info">
                    <h3>Temukan Potensi Dirimu</h3>
                    <p class="price">Rp 95.000</p>
                    <button class="btn-add" onclick="addCart('Temukan Potensi Dirimu', 95000)">Tambah</button>
                </div>
            </article>
        </div>
        <section class="creator-section">
    <h2 id="sectionTitle">Behind Alyona</h2>
    <div class="creator-container">
        <div class="creator-card">
            <div class="creator-image">
                <img src="fotoAlya.jpeg" alt="Website Creator">
            </div>
            <div class="creator-info">
                <h3>Shafira Alya Putri</h3>
                <p class="role">Lead Web Developer & Curator</p>
                <p class="bio">Passionate about books and digital experiences. Building Alyona to spread the magic of reading.</p>
                <div class="creator-socials">
                    <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="#"><i class="fa-brands fa-github"></i></a>
                    <a href="#"><i class="fa-solid fa-envelope"></i></a>
                </div>
            </div>
            <div class="creator-image">
                <img src="fotoNovi.jpeg" alt="Website Creator">
            </div>
            <div class="creator-info">
                <h3>Novia Anggini Handayani</h3>
                <p class="role">Lead Web Developer & Curator</p>
                <p class="bio">Passionate about books and digital experiences. Building Alyona to spread the magic of reading.</p>
                <div class="creator-socials">
                    <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="#"><i class="fa-brands fa-github"></i></a>
                    <a href="#"><i class="fa-solid fa-envelope"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
    </main>

    <div id="cartModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeCart()">&times;</span>
            <h2>Keranjang Belanja</h2>
            <ul id="cartItems"></ul>
            <div class="total-container">
                <p id="total">Total: Rp 0</p>
            </div>
            <div class="modal-footer">
                <button class="btn-checkout" onclick="checkout()">Checkout Sekarang</button>
                <button class="btn-tutup" onclick="closeCart()">Lanjutkan Belanja</button>
            </div>
        </div>
    </div>

    <div id="paymentModal" class="modal">
        <div class="modal-content" style="max-width: 500px;">
            <span class="close" onclick="closePayment()">&times;</span>
            <h2>Detail Pembayaran</h2>
            <hr>
            <div id="paymentDetails" style="text-align: left; margin: 15px 0; line-height: 1.6;">
                </div>
            <hr>
            <div class="form-group" style="text-align: left; margin-top: 15px;">
                <label for="paymentMethod">Pilih Metode Pembayaran:</label>
                <select id="paymentMethod" style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 5px;">
                    <option value="Transfer Bank (BCA)">Transfer Bank (BCA)</option>
                    <option value="Transfer Bank (Mandiri)">Transfer Bank (Mandiri)</option>
                    <option value="E-Wallet (GoPay/OVO)">E-Wallet (GoPay/OVO)</option>
                    <option value="QRIS">QRIS</option>
                </select>
            </div>
            <div class="modal-footer">
                <button class="btn-checkout" onclick="processPayment()" style="width: 100%;">Bayar Sekarang</button>
            </div>
        </div>
    </div>

    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeLogin()">&times;</span>
            <h2>Login Akun</h2>
            <div class="form-group">
                <input type="text" id="username" placeholder="Username" required>
                <input type="password" id="password" placeholder="Password" required>
            </div>
            <button class="btn-login" onclick="login()">Login</button>
        </div>
    </div>

    <footer class="main-footer">
    <div class="footer-container">
        <div class="footer-brand">
            <img src="ALYONA.png" alt="Alyona Logo" class="footer-logo">
            <p>Membawa keajaiban literasi langsung ke genggamanmu. Temukan koleksi buku terbaik hanya di Alyona.</p>
            <div class="footer-socials">
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
            </div>
        </div>

        <div class="footer-contact">
            <h3>Contact Info</h3>
            <ul>
                <li><i class="fa-solid fa-location-dot"></i> Jl. Imajinasi No. 123, Jakarta</li>
                <li><i class="fa-solid fa-phone"></i> +62 812-3456-7890</li>
                <li><i class="fa-solid fa-envelope"></i> hello@alyona.com</li>
            </ul>
        </div>

        <div class="footer-links">
            <h3>Bantuan</h3>
            <ul>
                <li><a href="#">Cara Pembelian</a></li>
                <li><a href="#">Syarat & Ketentuan</a></li>
                <li><a href="#">Kebijakan Privasi</a></li>
            </ul>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; 2026 Alyona E-Bookstore. All Rights Reserved.</p>
    </div>
</footer>

    <script src="script.js"></script>
</body>
</html>