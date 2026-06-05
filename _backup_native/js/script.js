
/**
 * Data stok console PlayStation
 * Menggunakan const karena referensi object tidak berubah
 */
const stokConsole = {
    ps3: { nama: "PlayStation 3", stok: 4, harga: 10000 },
    ps4: { nama: "PlayStation 4", stok: 5, harga: 15000 },
    ps5: { nama: "PlayStation 5", stok: 3, harga: 25000 }
};

/**
 * Fungsi untuk mengatur tema (dark/light mode)
 * Menyimpan state tema ke localStorage agar persisten
 */
const initTheme = () => {
    // Ambil tema yang tersimpan di localStorage
    const savedTheme = localStorage.getItem('theme');
    
    // Jika ada tema tersimpan, terapkan
    if (savedTheme) {
        document.body.setAttribute('data-theme', savedTheme);
        updateThemeIcon(savedTheme);
    }
};

/**
 * Fungsi toggle tema antara dark dan light
 */
const toggleTheme = () => {
    // Cek tema saat ini
    const currentTheme = document.body.getAttribute('data-theme');
    
    // Toggle tema
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    // Terapkan tema baru
    document.body.setAttribute('data-theme', newTheme);
    
    // Simpan ke localStorage (persisten)
    localStorage.setItem('theme', newTheme);
    
    // Update icon tombol
    updateThemeIcon(newTheme);
};

/**
 * Fungsi untuk update icon tombol tema
 * @param {string} theme - Tema saat ini ('dark' atau 'light')
 */
const updateThemeIcon = (theme) => {
    const themeBtn = document.getElementById('btn-theme');
    const icon = themeBtn.querySelector('i');
    
    if (theme === 'dark') {
        icon.className = 'bi bi-sun-fill';
        themeBtn.setAttribute('title', 'Light Mode');
    } else {
        icon.className = 'bi bi-moon-fill';
        themeBtn.setAttribute('title', 'Dark Mode');
    }
};

/**
 * Fungsi untuk menyewa console
 * Mengurangi stok dan menampilkan alert konfirmasi
 * @param {string} tipe - Tipe console (ps3, ps4, ps5)
 */
const sewaConsole = (tipe) => {
    // Validasi tipe console
    if (!stokConsole[tipe]) {
        alert('Tipe console tidak valid!');
        return;
    }
    
    // Cek ketersediaan stok
    if (stokConsole[tipe].stok <= 0) {
        alert(`Maaf, ${stokConsole[tipe].nama} sedang tidak tersedia!`);
        return;
    }
    
    // Kurangi stok
    stokConsole[tipe].stok--;
    
    // Update tampilan stok di card
    updateStokDisplay(tipe);
    
    // Update statistik dashboard
    updateStatistik();
    
    // Tampilkan alert konfirmasi
    alert(`Berhasil menyewa ${stokConsole[tipe].nama}!\nSisa stok: ${stokConsole[tipe].stok} unit`);
};

/**
 * Fungsi untuk update tampilan stok pada card
 * @param {string} tipe - Tipe console
 */
const updateStokDisplay = (tipe) => {
    const stokElement = document.getElementById(`stok-${tipe}`);
    if (stokElement) {
        stokElement.textContent = stokConsole[tipe].stok;
        
        // Tambah efek visual jika stok menipis
        if (stokConsole[tipe].stok <= 2) {
            stokElement.classList.add('text-danger', 'fw-bold');
        }
        
        // Disable tombol jika stok habis
        const btnSewa = document.getElementById(`btn-sewa-${tipe}`);
        if (stokConsole[tipe].stok === 0 && btnSewa) {
            btnSewa.disabled = true;
            btnSewa.classList.remove('btn-primary');
            btnSewa.classList.add('btn-secondary');
            btnSewa.innerHTML = '<i class="bi bi-x-circle"></i> Habis';
        }
    }
};

/**
 * Fungsi untuk update statistik dashboard
 */
const updateStatistik = () => {
    // Hitung total stok tersedia
    let totalTersedia = 0;
    let totalDisewa = 0;
    const totalUnit = 12; // Total unit awal
    
    for (const key in stokConsole) {
        totalTersedia += stokConsole[key].stok;
    }
    
    totalDisewa = totalUnit - totalTersedia;
    
    // Update tampilan
    const elTersedia = document.getElementById('stat-tersedia');
    const elDisewa = document.getElementById('stat-disewa');
    
    if (elTersedia) elTersedia.textContent = totalTersedia;
    if (elDisewa) elDisewa.textContent = totalDisewa;
};

/**
 * Fungsi untuk menambahkan item ke wishlist
 * Menggunakan sessionStorage (hilang saat browser ditutup)
 * @param {string} tipe - Tipe console
 */
const tambahKeWishlist = (tipe) => {
    // Validasi tipe
    if (!stokConsole[tipe]) {
        alert('Item tidak valid!');
        return;
    }
    
    // Ambil wishlist dari sessionStorage
    let wishlist = JSON.parse(sessionStorage.getItem('wishlist')) || [];
    
    // Cek apakah item sudah ada di wishlist
    const itemExists = wishlist.find(item => item.tipe === tipe);
    
    if (itemExists) {
        // Jika sudah ada, tambah jumlahnya
        itemExists.jumlah++;
    } else {
        // Jika belum ada, tambahkan item baru
        wishlist.push({
            tipe: tipe,
            nama: stokConsole[tipe].nama,
            harga: stokConsole[tipe].harga,
            jumlah: 1
        });
    }
    
    // Simpan kembali ke sessionStorage
    sessionStorage.setItem('wishlist', JSON.stringify(wishlist));
    
    // Update badge di navbar
    updateWishlistBadge();
    
    // Tampilkan notifikasi
    alert(`${stokConsole[tipe].nama} ditambahkan ke Wishlist!`);
};

/**
 * Fungsi untuk menghapus item dari wishlist
 * @param {string} tipe - Tipe console yang akan dihapus
 */
const hapusDariWishlist = (tipe) => {
    // Ambil wishlist dari sessionStorage
    let wishlist = JSON.parse(sessionStorage.getItem('wishlist')) || [];
    
    // Filter untuk menghapus item dengan tipe tertentu
    wishlist = wishlist.filter(item => item.tipe !== tipe);
    
    // Simpan kembali ke sessionStorage
    sessionStorage.setItem('wishlist', JSON.stringify(wishlist));
    
    // Update badge dan tampilan modal
    updateWishlistBadge();
    renderWishlistModal();
};

/**
 * Fungsi untuk update badge wishlist di navbar
 */
const updateWishlistBadge = () => {
    const wishlist = JSON.parse(sessionStorage.getItem('wishlist')) || [];
    const badge = document.getElementById('wishlist-badge');
    
    // Hitung total item
    let totalItem = 0;
    wishlist.forEach(item => {
        totalItem += item.jumlah;
    });
    
    if (badge) {
        badge.textContent = totalItem;
        
        // Sembunyikan badge jika wishlist kosong
        badge.style.display = totalItem > 0 ? 'inline-block' : 'none';
    }
};

/**
 * Fungsi untuk render isi modal wishlist
 */
const renderWishlistModal = () => {
    const wishlist = JSON.parse(sessionStorage.getItem('wishlist')) || [];
    const modalBody = document.getElementById('wishlist-content');
    
    if (!modalBody) return;
    
    // Kosongkan isi modal
    modalBody.innerHTML = '';
    
    if (wishlist.length === 0) {
        // Jika wishlist kosong
        modalBody.innerHTML = `
            <div class="text-center py-4">
                <i class="bi bi-cart-x fs-1 text-muted"></i>
                <p class="text-muted mt-2">Wishlist kosong</p>
            </div>
        `;
        return;
    }
    
    // Hitung total harga
    let totalHarga = 0;
    
    // Render setiap item
    wishlist.forEach(item => {
        const subtotal = item.harga * item.jumlah;
        totalHarga += subtotal;
        
        const itemElement = document.createElement('div');
        itemElement.className = 'wishlist-item d-flex justify-content-between align-items-center p-3 border-bottom';
        itemElement.innerHTML = `
            <div>
                <h6 class="mb-1">${item.nama}</h6>
                <small class="text-muted">Rp ${item.harga.toLocaleString('id-ID')}/jam × ${item.jumlah}</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="fw-bold">Rp ${subtotal.toLocaleString('id-ID')}</span>
                <button class="btn btn-sm btn-outline-danger" onclick="hapusDariWishlist('${item.tipe}')" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        modalBody.appendChild(itemElement);
    });
    
    // Tambahkan total
    const totalElement = document.createElement('div');
    totalElement.className = 'p-3 bg-light';
    totalElement.innerHTML = `
        <div class="d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Total Estimasi:</h6>
            <h5 class="mb-0 text-primary fw-bold">Rp ${totalHarga.toLocaleString('id-ID')}</h5>
        </div>
    `;
    modalBody.appendChild(totalElement);
};
/**
 * Fungsi untuk validasi dan submit form penyewaan
 * @param {Event} event - Event submit form
 */
const handleFormSubmit = (event) => {
    // Mencegah reload halaman
    event.preventDefault();
    
    // Ambil nilai dari form
    const nama = document.getElementById('nama').value.trim();
    const tipe = document.getElementById('tipe').value;
    const durasi = parseInt(document.getElementById('durasi').value);
    const tanggal = document.getElementById('tanggal').value;
    
    // Validasi field tidak kosong
    if (!nama || !tipe || !durasi || !tanggal) {
        alert('Mohon lengkapi semua field!');
        return;
    }
    
    // Validasi nama minimal 3 karakter
    if (nama.length < 3) {
        alert('Nama minimal 3 karakter!');
        return;
    }
    
    // Validasi durasi minimal 1 jam
    if (durasi < 1) {
        alert('Durasi minimal 1 jam!');
        return;
    }
    
    // Validasi tanggal tidak boleh di masa lalu
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const selectedDate = new Date(tanggal);
    
    if (selectedDate < today) {
        alert('Tanggal tidak boleh di masa lalu!');
        return;
    }
    
    // Cek stok console
    if (stokConsole[tipe].stok <= 0) {
        alert(`Maaf, ${stokConsole[tipe].nama} sedang tidak tersedia!`);
        return;
    }
    
    // Proses penyewaan (kurangi stok)
    sewaConsole(tipe);
    
    // Tambahkan ke tabel
    tambahKeTable(nama, tipe, durasi);
    
    // Reset form
    event.target.reset();
    
    // Notifikasi sukses
    alert(`Penyewaan untuk ${nama} berhasil dicatat!`);
};

/**
 * Fungsi untuk menambahkan data ke tabel penyewaan
 * @param {string} nama - Nama pelanggan
 * @param {string} tipe - Tipe console
 * @param {number} durasi - Durasi sewa dalam jam
 */
const tambahKeTable = (nama, tipe, durasi) => {
    const tbody = document.querySelector('table tbody');
    if (!tbody) return;
    
    // Hitung nomor urut
    const rows = tbody.querySelectorAll('tr');
    const noUrut = rows.length + 1;
    
    // Buat baris baru
    const newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td>${noUrut}</td>
        <td>${nama}</td>
        <td>${stokConsole[tipe].nama.replace('PlayStation ', 'PS')}</td>
        <td>${durasi} Jam</td>
        <td><span class="badge bg-warning">Disewa</span></td>
    `;
    
    // Tambahkan ke tabel
    tbody.appendChild(newRow);
};
/**
 * Event listener saat DOM selesai dimuat
 */
document.addEventListener('DOMContentLoaded', () => {
    // Inisialisasi tema dari localStorage
    initTheme();
    
    // Update badge wishlist dari sessionStorage
    updateWishlistBadge();
    
    // Event listener untuk tombol tema
    const btnTheme = document.getElementById('btn-theme');
    if (btnTheme) {
        btnTheme.addEventListener('click', toggleTheme);
    }
    
    // Event listener untuk form penyewaan
    const formSewa = document.getElementById('form-penyewaan');
    if (formSewa) {
        formSewa.addEventListener('submit', handleFormSubmit);
    }
    
    // Event listener untuk tombol sewa pada setiap card
    const btnSewaList = document.querySelectorAll('[data-action="sewa"]');
    btnSewaList.forEach(btn => {
        btn.addEventListener('click', () => {
            const tipe = btn.getAttribute('data-tipe');
            sewaConsole(tipe);
        });
    });
    
    // Event listener untuk tombol wishlist pada setiap card
    const btnWishlistList = document.querySelectorAll('[data-action="wishlist"]');
    btnWishlistList.forEach(btn => {
        btn.addEventListener('click', () => {
            const tipe = btn.getAttribute('data-tipe');
            tambahKeWishlist(tipe);
        });
    });
    
    // Event listener untuk modal wishlist
    const wishlistModal = document.getElementById('wishlistModal');
    if (wishlistModal) {
        wishlistModal.addEventListener('show.bs.modal', renderWishlistModal);
    }
    
    // Inisialisasi stok display
    for (const tipe in stokConsole) {
        updateStokDisplay(tipe);
    }
});
