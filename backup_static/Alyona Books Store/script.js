// --- 1. GLOBAL STATE & BOOKS DATA ---
const BOOKS_DATA = {
    "seporsi-mie-ayam": {
        id: "seporsi-mie-ayam",
        title: "Seporsi Mie Ayam Sebelum Mati",
        author: "Silvester",
        price: 95000,
        category: "Novel",
        rating: 4.8,
        stock: 5,
        discount: "10%",
        image: "seporsi mie ayam sebelum mati.jpg",
        description: "Buku fiksi yang menceritakan tentang perenungan mendalam tentang kehidupan, penyesalan, dan makna waktu melalui metafora semangkuk mie ayam hangat di akhir hayat seseorang."
    },
    "filosofi-teras": {
        id: "filosofi-teras",
        title: "Filosofi Teras",
        author: "Henry Manampiring",
        price: 99000,
        category: "Novel",
        rating: 4.9,
        stock: 12,
        discount: null,
        image: "Filosofi Teras.jpg",
        description: "Buku pengantar filsafat Stoisisme atau Stoik yang dikemas secara praktis untuk generasi masa kini demi mencapai ketenangan mental dan bebas dari kekhawatiran yang berlebih."
    },
    "merindu-cahaya": {
        id: "merindu-cahaya",
        title: "Merindu Cahaya De Amstel",
        author: "Arumi Ekowati",
        price: 90000,
        category: "Novel",
        rating: 4.7,
        stock: 3,
        discount: "15%",
        image: "merindu cahaya de amstel.jpg",
        description: "Mengisahkan perjalanan spiritual seorang gadis mualaf asal Belanda bernama Khadija di sela-sela keindahan kanal kota Amsterdam, penuh haru dan perjuangan cinta."
    },
    "laut-bercerita": {
        id: "laut-bercerita",
        title: "Laut Bercerita",
        author: "Leila S. Chudori",
        price: 85000,
        category: "Novel",
        rating: 5.0,
        stock: 8,
        discount: null,
        image: "laut bercerita.jpg",
        description: "Sebuah novel sejarah penting yang merekam perjuangan mahasiswa reformasi 1998, persahabatan, kekeluargaan, kehilangan, dan pengkhianatan di era rezim orde baru."
    },
    "sinyal-digital": {
        id: "sinyal-digital",
        title: "Pengolahan Sinyal Digital",
        author: "Dr. Eng. Wahyu",
        price: 95000,
        category: "Teknologi",
        rating: 4.5,
        stock: 4,
        discount: null,
        image: "pengolahan sinyal digital.jpg",
        description: "Buku teks ilmiah akademis yang mendalam mengenai teori representasi sinyal diskrit, transformasi Fourier, desain filter digital, serta aplikasi praktisnya di dunia elektronika."
    },
    "algoritma-pemrograman": {
        id: "algoritma-pemrograman",
        title: "Algoritma Pemrograman",
        author: "Rinaldi Munir",
        price: 105000,
        category: "Teknologi",
        rating: 4.8,
        stock: 15,
        discount: "5%",
        image: "Algortima pemograman.jpg",
        description: "Panduan komprehensif bagi pemula untuk memahami logika berpikir terstruktur, struktur data, pseudocode, flowchart, serta implementasi coding di berbagai bahasa pemrograman."
    },
    "basis-data": {
        id: "basis-data",
        title: "Manajemen Basis Data",
        author: "Prof. Budi",
        price: 95000,
        category: "Bisnis",
        rating: 4.6,
        stock: 6,
        discount: null,
        image: "Manajemen Basis Data.jpg",
        description: "Pembahasan mendalam tentang perancangan ERD, normalisasi data, query SQL tingkat lanjut, serta optimasi performa sistem database untuk kebutuhan korporasi skala besar."
    },
    "digital-trading": {
        id: "digital-trading",
        title: "Digital Trading di Indonesia",
        author: "Riko Sanjaya",
        price: 85000,
        category: "Bisnis",
        rating: 4.4,
        stock: 2,
        discount: "10%",
        image: "Perkembangan Digital Trading dan Ekosistemnya di Indonesia Membangun Optimisme Ekonomi Melalui Akselerasi Digital.jpg",
        description: "Buku praktis yang membedah peta perkembangan perdagangan digital di Indonesia, analisis tren pasar saham/kripto, serta regulasi pemerintah dalam mendorong akselerasi ekonomi digital."
    },
    "menulis-membaca": {
        id: "menulis-membaca",
        title: "Menulis Membaca Kehidupan",
        author: "M. Aan Mansyur",
        price: 80000,
        category: "Self Development",
        rating: 4.7,
        stock: 9,
        discount: null,
        image: "Menulis Membaca Kehidupan.jpg",
        description: "Esai reflektif yang mengajak pembaca untuk menggali diri sendiri melalui kebiasaan membaca kritis dan meluangkan waktu untuk mengekspresikan pikiran lewat tulisan harian."
    },
    "potensi-diri": {
        id: "potensi-diri",
        title: "Temukan Potensi Dirimu",
        author: "Aditya Pratama",
        price: 95000,
        category: "Self Development",
        rating: 4.8,
        stock: 14,
        discount: null,
        image: "Temukan Potensi Dirimu Motivasi dan Pengembangan Diri Anak Muda.jpg",
        description: "Buku motivasional penuh inspirasi untuk membimbing anak muda dalam merancang rencana masa depan (life mapping), mengenali kekuatan diri, serta membangun habit positif."
    }
};

let cart = [];
let isLoggedIn = false;
let currentUser = "";
let activeDiscount = 0; // dalam persen
let couponCode = "";

// --- 2. TOAST NOTIFICATION UTILITY ---
function showToast(message, type = "success") {
    const container = document.getElementById("toastContainer");
    if (!container) return;

    const toast = document.createElement("div");
    toast.className = `toast ${type}`;

    let icon = "fa-circle-check";
    if (type === "error") icon = "fa-circle-xmark";
    if (type === "info") icon = "fa-circle-info";

    toast.innerHTML = `
        <i class="fa-solid ${icon}"></i>
        <span>${message}</span>
    `;

    container.appendChild(toast);

    // Otomatis hapus setelah 3,5 detik dengan transisi CSS
    setTimeout(() => {
        toast.classList.add("toast-closing");
        setTimeout(() => {
            toast.remove();
        }, 300);
    }, 3500);
}

// --- 3. THEME TOGGLE (DARK MODE) ---
function initTheme() {
    const savedTheme = localStorage.getItem("theme");
    const body = document.body;
    const themeBtn = document.getElementById("themeToggle");
    
    if (savedTheme === "dark") {
        body.classList.add("dark-mode");
        if (themeBtn) themeBtn.innerHTML = '<i class="fa-solid fa-sun"></i>';
    } else {
        body.classList.remove("dark-mode");
        if (themeBtn) themeBtn.innerHTML = '<i class="fa-solid fa-moon"></i>';
    }
}

function toggleTheme() {
    const body = document.body;
    const themeBtn = document.getElementById("themeToggle");

    if (body.classList.contains("dark-mode")) {
        body.classList.remove("dark-mode");
        themeBtn.innerHTML = '<i class="fa-solid fa-moon"></i>';
        localStorage.setItem("theme", "light");
        showToast("Mode terang diaktifkan", "info");
    } else {
        body.classList.add("dark-mode");
        themeBtn.innerHTML = '<i class="fa-solid fa-sun"></i>';
        localStorage.setItem("theme", "dark");
        showToast("Mode gelap diaktifkan", "info");
    }
}

// --- 4. BOOK DETAIL MODAL ---
function openBookDetail(bookId) {
    const book = BOOKS_DATA[bookId];
    if (!book) return;

    const detailModal = document.getElementById("detailModal");
    const detailLayout = document.getElementById("detailModalLayout");

    let discountBadge = book.discount ? `<span class="badge-discount" style="position:static; margin-bottom:10px; display:inline-block;">Diskon ${book.discount}</span>` : "";
    let stockBadge = book.stock <= 5 
        ? `<span class="stock-indicator stock-low">Stok Terbatas (Sisa ${book.stock} pcs)</span>`
        : `<span class="stock-indicator stock-ok">Stok Tersedia (${book.stock} pcs)</span>`;

    detailLayout.innerHTML = `
        <div class="detail-img-container">
            <img src="${book.image}" alt="${book.title}">
        </div>
        <div class="detail-info">
            <span class="book-author">${book.author}</span>
            <h3 class="detail-title">${book.title}</h3>
            <div class="book-rating" style="margin-bottom: 5px;">
                <i class="fa-solid fa-star"></i>
                <span>${book.rating} / 5.0 (Rating Buku)</span>
            </div>
            ${discountBadge}
            <p class="price" style="font-size:24px; margin-bottom: 10px;">Rp ${book.price.toLocaleString('id-ID')}</p>
            <div style="margin-bottom: 15px;">${stockBadge}</div>
            <p style="font-weight:700; font-size:13px; text-transform:uppercase; color:var(--text-main); margin-bottom:5px;">Sinopsis Buku:</p>
            <p class="detail-description">${book.description}</p>
            <button class="btn-add" onclick="event.stopPropagation(); addCart('${book.title}', ${book.price}, '${bookId}'); closeBookDetail();" style="margin-top:10px;">
                <i class="fa-solid fa-cart-plus"></i> Tambah ke Keranjang
            </button>
        </div>
    `;

    detailModal.style.display = "flex";
}

function closeBookDetail() {
    document.getElementById("detailModal").style.display = "none";
}

// --- 5. CORE CART FUNCTIONS ---
function addCart(name, price, bookId) {
    const book = BOOKS_DATA[bookId];
    if (!book) return;

    const existingItem = cart.find(item => item.id === bookId);

    if (existingItem) {
        if (existingItem.qty >= book.stock) {
            showToast(`Gagal: Stok terbatas! Hanya tersedia ${book.stock} pcs untuk buku ini.`, "error");
            return;
        }
        existingItem.qty++;
    } else {
        cart.push({
            id: bookId,
            name: book.title,
            price: book.price,
            qty: 1,
            image: book.image
        });
    }

    updateCartCount();
    showToast(`"${book.title}" berhasil masuk keranjang!`, "success");
    updateCartDisplayInModal();
}

function updateCartCount() {
    const countEl = document.getElementById("cartCount");
    if (countEl) {
        const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
        countEl.innerText = totalItems;
        countEl.style.display = totalItems > 0 ? "flex" : "none";
    }
}

function updateCartDisplayInModal() {
    const list = document.getElementById("cartItems");
    const subtotalEl = document.getElementById("subtotalPrice");
    const discountEl = document.getElementById("discountPrice");
    const grandTotalEl = document.getElementById("grandTotalPrice");

    list.innerHTML = "";
    let subtotal = 0;

    if (cart.length === 0) {
        list.innerHTML = `
            <li style="text-align:center; border:none; padding: 40px; color: var(--text-muted); display:flex; flex-direction:column; align-items:center; gap:12px; width:100%;">
                <i class="fa-solid fa-basket-shopping" style="font-size: 36px; opacity:0.5; color:var(--primary);"></i>
                <span>Keranjang belanja Anda masih kosong 🛒</span>
            </li>
        `;
        if (subtotalEl) subtotalEl.innerText = "Rp 0";
        if (discountEl) discountEl.innerText = "Rp 0";
        if (grandTotalEl) grandTotalEl.innerText = "Rp 0";
        return;
    }

    cart.forEach((item, index) => {
        const itemTotal = item.price * item.qty;
        subtotal += itemTotal;

        let li = document.createElement("li");
        li.innerHTML = `
            <div class="cart-item-info">
                <span class="cart-item-title">${item.name}</span>
                <span class="cart-item-price">Rp ${item.price.toLocaleString('id-ID')}</span>
            </div>
            <div class="cart-item-controls">
                <button class="qty-btn" onclick="adjustQty(${index}, -1)">-</button>
                <span class="qty-number">${item.qty}</span>
                <button class="qty-btn" onclick="adjustQty(${index}, 1)">+</button>
                <button onclick="removeItem(${index})" style="background:none; border:none; color:var(--danger); cursor:pointer; font-size: 16px; margin-left: 10px;">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </div>
        `;
        list.appendChild(li);
    });

    const discountVal = subtotal * (activeDiscount / 100);
    const grandTotal = subtotal - discountVal;

    if (subtotalEl) subtotalEl.innerText = "Rp " + subtotal.toLocaleString('id-ID');
    if (discountEl) discountEl.innerText = "- Rp " + discountVal.toLocaleString('id-ID');
    if (grandTotalEl) grandTotalEl.innerText = "Rp " + grandTotal.toLocaleString('id-ID');
}

function adjustQty(index, amount) {
    const item = cart[index];
    const book = BOOKS_DATA[item.id];
    if (!book) return;

    const newQty = item.qty + amount;
    if (newQty <= 0) {
        removeItem(index);
    } else if (newQty > book.stock) {
        showToast(`Batas Stok Tercapai! Hanya tersedia ${book.stock} pcs.`, "error");
    } else {
        item.qty = newQty;
        updateCartCount();
        updateCartDisplayInModal();
    }
}

function removeItem(index) {
    const removedName = cart[index].name;
    cart.splice(index, 1);
    updateCartCount();
    updateCartDisplayInModal();
    showToast(`"${removedName}" dihapus dari keranjang.`, "info");
}

function openCart() {
    updateCartDisplayInModal();
    document.getElementById("cartModal").style.display = "flex";
}

function closeCart() {
    document.getElementById("cartModal").style.display = "none";
}

// --- 6. PROMO CODE / COUPON LOGIC ---
function applyCoupon() {
    const input = document.getElementById("couponInput");
    if (!input) return;

    const code = input.value.trim().toUpperCase();

    if (code === "ALYONA20") {
        activeDiscount = 20;
        couponCode = "ALYONA20";
        showToast("Kupon ALYONA20 berhasil dipasang! Diskon 20% diterapkan.", "success");
        updateCartDisplayInModal();
        input.value = "";
    } else if (code === "") {
        showToast("Masukkan kode kupon terlebih dahulu.", "info");
    } else {
        showToast("Kode kupon tidak valid atau telah kedaluwarsa.", "error");
    }
}

// --- 7. CHECKOUT & PAYMENT LOGIC ---
function checkout() {
    if (!isLoggedIn) {
        showToast("Akses Ditolak: Harap masuk/login terlebih dahulu.", "error");
        closeCart();
        openLogin();
        return;
    }

    if (cart.length === 0) {
        showToast("Keranjang Anda masih kosong!", "error");
        return;
    }

    closeCart();
    openPayment();
}

function openPayment() {
    if (!isLoggedIn) return;
    
    // Calculate subtotal & totals
    let subtotal = 0;
    cart.forEach(item => subtotal += (item.price * item.qty));
    const discountVal = subtotal * (activeDiscount / 100);
    const shipping = subtotal > 150000 ? 0 : 15000;
    const grandTotal = subtotal - discountVal + shipping;

    const details = document.getElementById("paymentDetails");
    let itemsHtml = "";
    cart.forEach(item => {
        itemsHtml += `
            <div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:6px; color:var(--text-muted);">
                <span>${item.name} (x${item.qty})</span>
                <span>Rp ${(item.price * item.qty).toLocaleString('id-ID')}</span>
            </div>
        `;
    });

    details.innerHTML = `
        <div style="background:var(--bg-input); padding: 18px; border-radius: var(--border-radius-md); border:1px solid var(--border-color); width:100%; display:flex; flex-direction:column; gap:12px;">
            <div style="border-bottom:1px dashed var(--border-color); padding-bottom:10px;">
                <p style="font-weight:700; margin-bottom:5px; color:var(--text-main);">Daftar Buku:</p>
                ${itemsHtml}
            </div>
            <div style="display:flex; flex-direction:column; gap:5px; border-bottom:1px dashed var(--border-color); padding-bottom:10px; font-size:13px;">
                <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
                    <span>Subtotal:</span>
                    <span>Rp ${subtotal.toLocaleString('id-ID')}</span>
                </div>
                ${activeDiscount > 0 ? `
                <div style="display:flex; justify-content:space-between; color:var(--danger); font-weight:600;">
                    <span>Diskon Kupon (${couponCode}):</span>
                    <span>- Rp ${discountVal.toLocaleString('id-ID')}</span>
                </div>
                ` : ""}
                <div style="display:flex; justify-content:space-between; color:var(--text-muted);">
                    <span>Ongkos Kirim:</span>
                    <span>${shipping === 0 ? '<span style="color:var(--success); font-weight:700;">GRATIS</span>' : `Rp ${shipping.toLocaleString('id-ID')}`}</span>
                </div>
            </div>
            <div style="display:flex; justify-content:space-between; font-weight:800; font-size:16px; color:var(--text-main);">
                <span>Total Pembayaran:</span>
                <span style="color:var(--primary);">Rp ${grandTotal.toLocaleString('id-ID')}</span>
            </div>
        </div>
    `;

    // Pasang otomatis nama user di form jika ada
    const nameInput = document.getElementById("buyerName");
    if (nameInput && currentUser) {
        nameInput.value = currentUser;
    }

    document.getElementById("paymentModal").style.display = "flex";
}

// Menutup modal pembayaran
function closePayment() {
    document.getElementById("paymentModal").style.display = "none";
}

function processPayment() {
    const buyerName = document.getElementById("buyerName").value.trim();
    const buyerEmail = document.getElementById("buyerEmail").value.trim();
    const buyerAddress = document.getElementById("buyerAddress").value.trim();
    const buyerPhone = document.getElementById("buyerPhone").value.trim();
    const method = document.getElementById("paymentMethod").value;

    if (!buyerName || !buyerEmail || !buyerAddress || !buyerPhone) {
        showToast("Gagal: Mohon lengkapi semua data pengiriman Anda.", "error");
        return;
    }

    // Hitung total akhir
    let subtotal = 0;
    cart.forEach(item => subtotal += (item.price * item.qty));
    const discountVal = subtotal * (activeDiscount / 100);
    const shipping = subtotal > 150000 ? 0 : 15000;
    const grandTotal = subtotal - discountVal + shipping;

    closePayment();

    // Generate kode invoice unik
    const invoiceId = "ALY-" + Math.floor(100000 + Math.random() * 900000);
    const invoiceModal = document.getElementById("invoiceModal");
    const invoiceContent = document.getElementById("invoiceModalContent");

    invoiceContent.innerHTML = `
        <div class="invoice-card">
            <div class="invoice-header">
                <div class="invoice-icon"><i class="fa-solid fa-circle-check"></i></div>
                <h2 style="margin-bottom:5px;">Pembayaran Sukses!</h2>
                <p style="color:var(--text-muted); font-size:14px;">Terima kasih telah berbelanja di Alyona E-Bookstore.</p>
                <span class="invoice-code">${invoiceId}</span>
            </div>
            
            <div class="invoice-details">
                <div class="invoice-row">
                    <span style="color:var(--text-muted);">Nama Penerima:</span>
                    <span style="font-weight:600; color:var(--text-main);">${buyerName}</span>
                </div>
                <div class="invoice-row">
                    <span style="color:var(--text-muted);">Metode Pembayaran:</span>
                    <span style="font-weight:600; color:var(--text-main);">${method}</span>
                </div>
                <div class="invoice-row">
                    <span style="color:var(--text-muted);">Alamat Pengiriman:</span>
                    <span style="font-weight:600; color:var(--text-main); text-align:right; max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="${buyerAddress}">${buyerAddress}</span>
                </div>
                <div class="invoice-row">
                    <span style="color:var(--text-muted);">Jumlah Buku:</span>
                    <span style="font-weight:600; color:var(--text-main);">${cart.reduce((sum, item) => sum + item.qty, 0)} Pcs</span>
                </div>
                <div class="invoice-row">
                    <span>Total Pembayaran:</span>
                    <span style="color:var(--primary); font-weight:800;">Rp ${grandTotal.toLocaleString('id-ID')}</span>
                </div>
            </div>
            
            <div class="invoice-tracker">
                <div class="tracker-bar"></div>
                <div class="tracker-fill" id="trackerFill"></div>
                <div class="tracker-steps">
                    <div class="tracker-step completed">
                        <div class="tracker-circle"><i class="fa-solid fa-receipt"></i></div>
                        <span class="tracker-label">Diterima</span>
                    </div>
                    <div class="tracker-step active" id="trackerStep2">
                        <div class="tracker-circle"><i class="fa-solid fa-box-open"></i></div>
                        <span class="tracker-label">Diproses</span>
                    </div>
                    <div class="tracker-step" id="trackerStep3">
                        <div class="tracker-circle"><i class="fa-solid fa-truck"></i></div>
                        <span class="tracker-label">Dikirim</span>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer" style="margin-top:30px;">
                <button class="btn-checkout" onclick="closeInvoice()" style="width:100%;">Tutup & Kembali Belanja</button>
            </div>
        </div>
    `;

    invoiceModal.style.display = "flex";

    // Simulasi progress pelacakan pesanan
    setTimeout(() => {
        const fill = document.getElementById("trackerFill");
        const step2 = document.getElementById("trackerStep2");
        if (fill) fill.style.width = "50%";
        if (step2) step2.classList.add("completed");
    }, 3000);

    setTimeout(() => {
        const fill = document.getElementById("trackerFill");
        const step3 = document.getElementById("trackerStep3");
        if (fill) fill.style.width = "80%";
        if (step3) {
            step3.classList.add("active");
            step3.classList.add("completed");
            showToast("Kabar Baik: Buku pesanan Anda sedang dikirim oleh kurir! 🚚", "info");
        }
    }, 7000);

    // Reset keranjang belanja & kupon
    cart = [];
    activeDiscount = 0;
    couponCode = "";
    updateCartCount();
}

function closeInvoice() {
    document.getElementById("invoiceModal").style.display = "none";
}

// --- 8. AUTHENTICATION (LOGIN/LOGOUT) ---
function openLogin() {
    document.getElementById("loginModal").style.display = "flex";
}

function closeLogin() {
    document.getElementById("loginModal").style.display = "none";
}

function login() {
    const userField = document.getElementById("username");
    const passField = document.getElementById("password");
    const userValue = userField.value.trim();

    if (userValue !== "" && passField.value !== "") {
        isLoggedIn = true;
        currentUser = userValue;

        const userDisplay = document.getElementById("userDisplay");
        userDisplay.innerHTML = `<i class="fa-solid fa-circle-user"></i> <span style="font-size: 14px; font-weight: 600;">${currentUser}</span>`;
        userDisplay.style.background = "var(--primary-light)";
        userDisplay.style.color = "var(--primary)";
        userDisplay.style.border = "1px solid var(--primary)";
        
        document.getElementById("btnSignOut").style.display = "inline-block";
        
        showToast(`Selamat datang kembali, ${currentUser}! ✨`, "success");
        closeLogin();
        
        userField.value = "";
        passField.value = "";
    } else {
        showToast("Harap isi username dan password Anda.", "error");
    }
}

function logout() {
    if (confirm("Apakah Anda yakin ingin keluar?")) {
        isLoggedIn = false;
        currentUser = "";

        const userDisplay = document.getElementById("userDisplay");
        userDisplay.innerHTML = `<i class="fa-solid fa-user"></i>`;
        userDisplay.style.background = "";
        userDisplay.style.color = "";
        userDisplay.style.border = "";
        
        document.getElementById("btnSignOut").style.display = "none";
        
        // Reset state & kupon
        cart = [];
        activeDiscount = 0;
        couponCode = "";
        updateCartCount();
        
        showToast("Anda telah berhasil keluar.", "info");
    }
}

// --- 9. SEARCH & FILTERING SYSTEM ---
document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    
    const searchInput = document.getElementById('searchInput') || document.querySelector('.nav-center input');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const val = this.value.toLowerCase();
            const books = document.querySelectorAll('.book');
            const sectionTitle = document.getElementById('sectionTitle');
            
            books.forEach(book => {
                const title = book.querySelector('h3').innerText.toLowerCase();
                const author = book.querySelector('.book-author') ? book.querySelector('.book-author').innerText.toLowerCase() : "";
                book.style.display = (title.includes(val) || author.includes(val)) ? "flex" : "none";
            });

            if (sectionTitle) {
                sectionTitle.innerText = val !== "" ? `Hasil Pencarian: "${val}"` : "Semua Koleksi";
            }
        });
    }
});

function toggleKategori() {
    const menu = document.getElementById("menuKategori");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

function filterKategori(kategori) {
    const books = document.querySelectorAll('.book');
    const title = document.getElementById('sectionTitle');
    
    if (title) {
        title.innerText = (kategori === 'Semua') ? 'Semua Koleksi Buku' : `Kategori: ${kategori}`;
    }

    books.forEach(book => {
        const cat = book.getAttribute('data-category');
        book.style.display = (kategori === 'Semua' || cat === kategori) ? 'flex' : 'none';
    });

    document.getElementById("menuKategori").style.display = "none";
}

function filterBestSeller() {
    const books = document.querySelectorAll('.book');
    const title = document.getElementById('sectionTitle');
    if (title) title.innerText = "Koleksi Best Seller";

    books.forEach(book => {
        const cat = book.getAttribute('data-category');
        // Kategori Novel dianggap best seller
        book.style.display = (cat === 'Novel') ? 'flex' : 'none';
    });
}

// --- 10. CLICK OUTSIDE TO CLOSE MODALS ---
window.onclick = function(event) {
    const modalCart = document.getElementById("cartModal");
    const modalLogin = document.getElementById("loginModal");
    const modalPayment = document.getElementById("paymentModal");
    const modalDetail = document.getElementById("detailModal");
    const modalInvoice = document.getElementById("invoiceModal");
    const menuKat = document.getElementById("menuKategori");

    if (event.target === modalCart) closeCart();
    if (event.target === modalLogin) closeLogin();
    if (event.target === modalPayment) closePayment();
    if (event.target === modalDetail) closeBookDetail();
    if (event.target === modalInvoice) closeInvoice();
    
    if (!event.target.closest('.dropdown')) {
        if (menuKat) menuKat.style.display = "none";
    }
}