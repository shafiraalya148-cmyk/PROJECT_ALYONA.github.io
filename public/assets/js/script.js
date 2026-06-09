// --- 1. GLOBAL STATE & BOOKS DATA ---
let BOOKS_DATA = {};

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
    if (!LaravelAuth.check) {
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
    if (!LaravelAuth.check) return;
    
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

    document.getElementById("paymentModal").style.display = "flex";
}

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

    let subtotal = 0;
    cart.forEach(item => subtotal += (item.price * item.qty));
    const discountVal = subtotal * (activeDiscount / 100);
    const shipping = subtotal > 150000 ? 0 : 15000;
    const grandTotal = subtotal - discountVal + shipping;

    const payload = {
        buyer_name: buyerName,
        buyer_phone: buyerPhone,
        buyer_email: buyerEmail,
        buyer_address: buyerAddress,
        payment_method: method,
        subtotal: subtotal,
        discount: discountVal,
        shipping: shipping,
        grand_total: grandTotal,
        items: cart.map(item => ({
            id: item.id,
            qty: item.qty,
            price: item.price
        }))
    };

    fetch(LaravelAuth.routes.checkout, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            closePayment();
            showInvoice(data);
            
            // Reset keranjang belanja & kupon
            cart = [];
            activeDiscount = 0;
            couponCode = "";
            updateCartCount();
        } else {
            showToast("Gagal checkout: " + data.message, "error");
        }
    })
    .catch(err => {
        console.error(err);
        showToast("Terjadi kesalahan sistem saat menghubungi server.", "error");
    });
}

function showInvoice(orderData) {
    const invoiceModal = document.getElementById("invoiceModal");
    const invoiceContent = document.getElementById("invoiceModalContent");

    invoiceContent.innerHTML = `
        <div class="invoice-card">
            <div class="invoice-header">
                <div class="invoice-icon"><i class="fa-solid fa-circle-check"></i></div>
                <h2 style="margin-bottom:5px;">Pembayaran Sukses!</h2>
                <p style="color:var(--text-muted); font-size:14px;">Terima kasih telah berbelanja di Alyona E-Bookstore.</p>
                <span class="invoice-code">${orderData.invoice_id}</span>
            </div>
            
            <div class="invoice-details">
                <div class="invoice-row">
                    <span style="color:var(--text-muted);">Nama Penerima:</span>
                    <span style="font-weight:600; color:var(--text-main);">${orderData.buyer_name}</span>
                </div>
                <div class="invoice-row">
                    <span style="color:var(--text-muted);">Metode Pembayaran:</span>
                    <span style="font-weight:600; color:var(--text-main);">${orderData.payment_method}</span>
                </div>
                <div class="invoice-row">
                    <span style="color:var(--text-muted);">Alamat Pengiriman:</span>
                    <span style="font-weight:600; color:var(--text-main); text-align:right; max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="${orderData.buyer_address}">${orderData.buyer_address}</span>
                </div>
                <div class="invoice-row">
                    <span style="color:var(--text-muted);">Jumlah Buku:</span>
                    <span style="font-weight:600; color:var(--text-main);">${orderData.total_qty} Pcs</span>
                </div>
                <div class="invoice-row">
                    <span>Total Pembayaran:</span>
                    <span style="color:var(--primary); font-weight:800;">Rp ${orderData.grand_total.toLocaleString('id-ID')}</span>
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
            
            <div class="modal-footer" style="margin-top:30px; gap: 10px; display: flex; flex-direction: column;">
                <a href="${orderData.download_url}" class="btn-checkout" style="width:100%; text-decoration:none; text-align:center;">
                    <i class="fa-solid fa-file-pdf"></i> Unduh Invoice PDF
                </a>
                <button class="btn-tutup" onclick="closeInvoice()" style="width:100%;">Tutup & Kembali Belanja</button>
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
}

function closeInvoice() {
    document.getElementById("invoiceModal").style.display = "none";
}

// --- 8. AUTHENTICATION (LOGIN/REGISTER/LOGOUT) ---
function openLogin() {
    document.getElementById("loginModal").style.display = "flex";
}

function closeLogin() {
    document.getElementById("loginModal").style.display = "none";
}

function switchAuthTab(type) {
    document.querySelectorAll('.auth-tab').forEach(tab => tab.classList.remove('active'));
    document.querySelectorAll('.auth-form').forEach(form => form.classList.remove('active'));
    
    if (type === 'login') {
        document.querySelectorAll('.auth-tab')[0].classList.add('active');
        document.getElementById('loginForm').classList.add('active');
    } else {
        document.querySelectorAll('.auth-tab')[1].classList.add('active');
        document.getElementById('registerForm').classList.add('active');
    }
}

function submitLogin() {
    const userVal = document.getElementById("username").value.trim();
    const passVal = document.getElementById("password").value;

    fetch(LaravelAuth.routes.login, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ username: userVal, password: passVal })
    })
    .then(res => {
        if (!res.ok) {
            return res.json().then(err => { throw new Error(err.message) });
        }
        return res.json();
    })
    .then(data => {
        if (data.success) {
            showToast(data.message, "success");
            closeLogin();
            setTimeout(() => location.reload(), 1000);
        }
    })
    .catch(err => {
        showToast(err.message || "Username atau password salah.", "error");
    });
}

function submitRegister() {
    const nameVal = document.getElementById("regName").value.trim();
    const userVal = document.getElementById("regUsername").value.trim();
    const emailVal = document.getElementById("regEmail").value.trim();
    const passVal = document.getElementById("regPassword").value;

    fetch(LaravelAuth.routes.register, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ name: nameVal, username: userVal, email: emailVal, password: passVal })
    })
    .then(res => {
        if (!res.ok) {
            return res.json().then(err => { throw new Error(err.message) });
        }
        return res.json();
    })
    .then(data => {
        if (data.success) {
            showToast(data.message, "success");
            closeLogin();
            setTimeout(() => location.reload(), 1000);
        }
    })
    .catch(err => {
        showToast(err.message || "Pendaftaran gagal.", "error");
    });
}

// --- 9. SEARCH & FILTERING SYSTEM ---
document.addEventListener('DOMContentLoaded', () => {
    initTheme();

    // Fetch dynamic books data
    fetch(LaravelAuth.routes.booksApi)
        .then(res => res.json())
        .then(data => {
            BOOKS_DATA = data;
        })
        .catch(err => {
            console.error("Gagal memuat API data buku:", err);
        });
    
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