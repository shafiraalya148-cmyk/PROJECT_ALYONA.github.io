<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Alyona - Toko Buku & Imajinasi')</title>
    
    <!-- FontAwesome Icons & Google Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        /* Custom enhancements for auth tabs & admin dashboard */
        .auth-tabs {
            display: flex;
            border-bottom: 2px solid var(--border-color);
            margin-bottom: 20px;
        }
        .auth-tab {
            flex: 1;
            text-align: center;
            padding: 10px;
            font-weight: 700;
            cursor: pointer;
            color: var(--text-muted);
            transition: var(--transition);
        }
        .auth-tab.active {
            color: var(--primary);
            border-bottom: 3px solid var(--primary);
            margin-bottom: -2px;
        }
        .auth-form {
            display: none;
        }
        .auth-form.active {
            display: block;
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: var(--bg-card);
            border-radius: var(--border-radius-md);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }
        .admin-table th, .admin-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        .admin-table th {
            background-color: var(--primary-light);
            color: var(--primary);
            font-weight: 700;
        }
        .btn-action {
            padding: 6px 12px;
            border-radius: var(--border-radius-sm);
            border: none;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .btn-edit {
            background-color: var(--warning);
            color: white;
        }
        .btn-delete {
            background-color: var(--danger);
            color: white;
        }
        .btn-create {
            background-color: var(--success);
            color: white;
            padding: 10px 18px;
            border-radius: var(--border-radius-md);
            display: inline-flex;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .admin-badge {
            background: #ffe4e6;
            color: #e11d48;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            border: 1px solid #fda4af;
        }
    </style>
</head>
<body>

    <!-- NAVBAR (GLASSMORPHISM) -->
    <nav class="navbar">
        <div class="nav-left">
            <a href="{{ route('home') }}" class="logo-container">
                <img src="{{ asset('assets/images/ALYONA.png') }}" alt="Alyona Logo" class="logo-img">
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

            <a href="{{ route('home') }}" class="nav-link">Home</a>
            <a href="javascript:void(0)" onclick="filterBestSeller()" class="nav-link">Best Seller</a>
            
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.books.index') }}" class="nav-link" style="color: var(--danger); font-weight: 800;">
                        <i class="fa-solid fa-gauge"></i> Admin CRUD
                    </a>
                @endif
            @endauth
        </div>

        <div class="nav-center">
            <div class="search-container">
                <input type="text" id="searchInput" placeholder="Cari Judul Buku atau Penulis...">
                <i class="fa-solid fa-magnifying-glass search-icon"></i>
            </div>
        </div>

        <div class="nav-right">
            <!-- Theme Mode Toggle -->
            <button id="themeToggle" class="theme-toggle" onclick="toggleTheme()" title="Ubah Mode Layar">
                <i class="fa-solid fa-moon"></i>
            </button>

            <!-- Cart Trigger -->
            <a href="#" class="icon-link" title="Keranjang" onclick="openCart(); return false;">
                <i class="fa-solid fa-cart-shopping"></i>
                <span id="cartCount">0</span>
            </a>
            
            <!-- Account Section -->
            <div id="userSection" style="display: flex; align-items: center; gap: 10px;">
                @auth
                    <a href="#" id="userDisplay" title="Akun" style="background: var(--primary-light); color: var(--primary); border: 1px solid var(--primary);">
                        <i class="fa-solid fa-circle-user"></i> <span style="font-size: 14px; font-weight: 600;">{{ auth()->user()->username }}</span>
                        @if(auth()->user()->role === 'admin')
                            <span class="admin-badge" style="margin-left: 5px;">Admin</span>
                        @endif
                    </a>
                    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <button id="btnSignOut" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();" style="background:none; border:none; color:#f43f5e; cursor:pointer; font-size: 16px;" title="Keluar">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                @else
                    <a href="#" id="userDisplay" title="Akun" onclick="openLogin(); return false;">
                        <i class="fa-solid fa-user"></i>
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- CONTENT AREA -->
    @yield('content')

    <!-- MODAL 1: KERANJANG BELANJA -->
    <div id="cartModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeCart()"><i class="fa-solid fa-xmark"></i></span>
            <h2>Keranjang Belanja</h2>
            
            <ul id="cartItems"></ul>

            <!-- Promo Coupon Input -->
            <div class="coupon-section">
                <input type="text" id="couponInput" placeholder="Kupon diskon (misal: ALYONA20)">
                <button class="btn-coupon" onclick="applyCoupon()">Pasang</button>
            </div>

            <!-- Detailed Total Payment -->
            <div class="total-container">
                <div class="total-row">
                    <span>Subtotal Produk:</span>
                    <span id="subtotalPrice">Rp 0</span>
                </div>
                <div class="total-row">
                    <span>Potongan Diskon:</span>
                    <span id="discountPrice" style="color: var(--danger); font-weight:700;">- Rp 0</span>
                </div>
                <div class="total-row grand-total">
                    <span>Total Pembayaran:</span>
                    <span id="grandTotalPrice">Rp 0</span>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn-checkout" onclick="checkout()">
                    <i class="fa-solid fa-credit-card"></i> Lanjut Ke Pembayaran
                </button>
                <button class="btn-tutup" onclick="closeCart()">Kembali Belanja</button>
            </div>
        </div>
    </div>

    <!-- MODAL 2: DETAIL ALAMAT & METODE PEMBAYARAN -->
    <div id="paymentModal" class="modal">
        <div class="modal-content" style="max-width: 520px;">
            <span class="close" onclick="closePayment()"><i class="fa-solid fa-xmark"></i></span>
            <h2>Informasi Pengiriman & Pembayaran</h2>
            
            <!-- Shipping Details Form -->
            <form id="checkoutForm" onsubmit="event.preventDefault(); processPayment();">
                <div class="checkout-grid">
                    <div class="form-group">
                        <label for="buyerName">Nama Lengkap Penerima</label>
                        <input type="text" id="buyerName" placeholder="Masukkan nama penerima" value="{{ auth()->check() ? auth()->user()->name : '' }}" required>
                    </div>
                    <div class="form-group">
                        <label for="buyerPhone">Nomor Telepon</label>
                        <input type="tel" id="buyerPhone" placeholder="Contoh: 081234567890" required>
                    </div>
                    <div class="form-group">
                        <label for="buyerEmail">Alamat Email</label>
                        <input type="email" id="buyerEmail" placeholder="Contoh: budi@gmail.com" value="{{ auth()->check() ? auth()->user()->email : '' }}" required>
                    </div>
                    <div class="form-group">
                        <label for="buyerAddress">Alamat Pengiriman Lengkap</label>
                        <textarea id="buyerAddress" placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan, kota/kabupaten" style="resize: none; height: 75px;" required></textarea>
                    </div>
                </div>
                
                <!-- Bill summary container -->
                <div id="paymentDetails" style="width: 100%; margin: 5px 0 15px 0;"></div>
                
                <!-- Payment Method Select -->
                <div class="form-group" style="margin-bottom: 25px;">
                    <label for="paymentMethod">Metode Pembayaran</label>
                    <select id="paymentMethod">
                        <option value="Transfer Bank (BCA)">Transfer Bank (BCA)</option>
                        <option value="Transfer Bank (Mandiri)">Transfer Bank (Mandiri)</option>
                        <option value="E-Wallet (GoPay/OVO)">E-Wallet (GoPay/OVO)</option>
                        <option value="QRIS">QRIS / LinkAja</option>
                    </select>
                </div>
                
                <div class="modal-footer">
                    <button type="submit" class="btn-confirm">
                        <i class="fa-solid fa-lock"></i> Konfirmasi & Bayar
                    </button>
                    <button type="button" class="btn-tutup" onclick="closePayment()">Kembali ke Keranjang</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: INVOICE & ORDER PROGRESS TRACKER -->
    <div id="invoiceModal" class="modal">
        <div class="modal-content" style="max-width: 500px;">
            <div id="invoiceModalContent" style="width: 100%;"></div>
        </div>
    </div>

    <!-- MODAL 4: LOGIN & REGISTER AKUN -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeLogin()"><i class="fa-solid fa-xmark"></i></span>
            
            <div class="auth-tabs">
                <div class="auth-tab active" onclick="switchAuthTab('login')">Masuk</div>
                <div class="auth-tab" onclick="switchAuthTab('register')">Daftar</div>
            </div>

            <!-- Login Form -->
            <form id="loginForm" class="auth-form active" onsubmit="event.preventDefault(); submitLogin();">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" placeholder="Masukkan username" required>
                </div>
                <div class="form-group" style="margin-bottom: 25px;">
                    <label for="password">Password</label>
                    <input type="password" id="password" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn-login">Masuk</button>
            </form>

            <!-- Register Form -->
            <form id="registerForm" class="auth-form" onsubmit="event.preventDefault(); submitRegister();">
                <div class="form-group">
                    <label for="regName">Nama Lengkap</label>
                    <input type="text" id="regName" placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="form-group">
                    <label for="regUsername">Username</label>
                    <input type="text" id="regUsername" placeholder="Masukkan username" required>
                </div>
                <div class="form-group">
                    <label for="regEmail">Email</label>
                    <input type="email" id="regEmail" placeholder="Masukkan alamat email" required>
                </div>
                <div class="form-group" style="margin-bottom: 25px;">
                    <label for="regPassword">Password</label>
                    <input type="password" id="regPassword" placeholder="Buat password baru" required>
                </div>
                <button type="submit" class="btn-login">Daftar Sekarang</button>
            </form>
        </div>
    </div>

    <!-- MODAL 5: DETAIL BUKU -->
    <div id="detailModal" class="modal">
        <div class="modal-content" style="max-width: 680px;">
            <span class="close" onclick="closeBookDetail()"><i class="fa-solid fa-xmark"></i></span>
            <h2>Detail Koleksi Buku</h2>
            <div class="modal-detail-layout" id="detailModalLayout">
                <!-- Diisi dinamis via JavaScript -->
            </div>
        </div>
    </div>

    <!-- MAIN FOOTER -->
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-brand">
                <img src="{{ asset('assets/images/ALYONA.png') }}" alt="Alyona Logo" class="footer-logo">
                <p>Membawa keajaiban literasi langsung ke genggamanmu. Temukan koleksi buku terbaik dengan kenyamanan berbelanja online hanya di Alyona E-Bookstore.</p>
                <div class="footer-socials">
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                </div>
            </div>

            <div class="footer-contact">
                <h3>Hubungi Kami</h3>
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

    <!-- Toast Notification Container -->
    <div id="toastContainer" class="toast-container"></div>

    <!-- Pass Authentication Status to JS -->
    <script>
        const LaravelAuth = {
            check: {{ auth()->check() ? 'true' : 'false' }},
            user: {!! auth()->check() ? json_encode(auth()->user()->only(['id', 'name', 'username', 'email'])) : 'null' !!},
            routes: {
                login: "{{ route('login') }}",
                register: "{{ route('register') }}",
                checkout: "{{ route('checkout') }}",
                booksApi: "{{ route('api.books') }}"
            }
        };
    </script>
    <script src="{{ asset('assets/js/script.js') }}"></script>
    @yield('scripts')
</body>
</html>
