<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Sehatku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        .halaman { display: none; }
        .halaman.active { display: block; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- HEADER -->
<header class="fixed top-0 w-full bg-white shadow-xl z-50 border-b-4 border-green-600">
    <div class="max-w-7xl mx-auto px-6 py-5 flex flex-col md:flex-row justify-between items-center gap-6">
        <h1 class="text-4xl font-bold text-green-600">Apotek Sehatku</h1>

        <div class="flex gap-8 text-lg font-bold">
            <button onclick="pindah('beranda')" class="px-8 py-3 rounded-xl bg-green-600 text-white">Beranda</button>
            <button onclick="pindah('tentang')" class="px-8 py-3 rounded-xl bg-gray-200 hover:bg-green-600 hover:text-white transition">Tentang Kami</button>
            <button onclick="pindah('keranjang')" class="px-8 py-3 rounded-xl bg-gray-200 hover:bg-green-600 hover:text-white transition">
                Keranjang (<span id="cartCount">0</span>)
            </button>
            <button onclick="pindah('kontak')" class="px-8 py-3 rounded-xl bg-gray-200 hover:bg-green-600 hover:text-white transition">Kontak</button>
        </div>

        <div class="flex gap-6">
            <a href="{{ route('admin.produk.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-bold">
                Admin Panel
            </a>
            <button id="authButton" onclick="bukaLogin()" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl font-bold">
                Login
            </button>
        </div>
    </div>
</header>

<main class="pt-32 pb-20">

    <!-- BERANDA -->
    <div id="beranda" class="halaman active">
        <div class="text-center py-20 bg-gradient-to-br from-green-500 to-teal-700 text-white rounded-3xl mb-16 mx-6">
            <h1 class="text-7xl font-bold mb-6">Apotek Sehatku</h1>
            <p class="text-3xl">Obat Asli • Vitamin • Alat Kesehatan Lengkap</p>
        </div>
        <h2 class="text-5xl font-bold text-center mb-12">Produk Kami</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10 max-w-7xl mx-auto px-6">
            @foreach(\App\Models\Produk::with('kategori')->get() as $p)
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition">
                @if($p->gambar)
                    <img src="{{ asset($p->gambar) }}" class="w-full h-64 object-cover">
                @else
                    <div class="bg-gray-200 h-64 flex items-center justify-center">
                        <i class="fas fa-pills text-8xl text-gray-400"></i>
                    </div>
                @endif
                <div class="p-8">
                    <span class="text-sm text-gray-500">{{ $p->kategori?->nama ?? 'Umum' }}</span>
                    <h3 class="text-2xl font-bold mt-2">{{ $p->nama }}</h3>
                    <p class="text-3xl font-bold text-green-600 mt-4">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                    <button onclick="tambahKeKeranjang('{{ addslashes($p->nama) }}', {{ $p->harga }})" 
                            class="w-full mt-6 bg-green-600 hover:bg-green-700 text-white py-4 rounded-xl font-bold text-xl">
                        + Keranjang
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- TENTANG KAMI  -->
    <div id="tentang" class="halaman">
        <div class="text-center py-20 bg-white">
            <h2 class="text-6xl font-bold text-gray-800 mb-6">Tentang Kami</h2>
            <p class="text-2xl text-gray-600 max-w-4xl mx-auto leading-relaxed">
                Apotek Sehatku menyediakan obat-obatan asli, vitamin berkualitas, dan alat kesehatan lengkap dengan pelayanan cepat, ramah, dan harga terjangkau. 
                Kami hadir sebagai mitra kesehatan terpercaya keluarga Indonesia sejak tahun 2015.
            </p>
        </div>

        <!-- MAPS + FOTO APOTEK BERSEBELAHAN -->
        <div class="grid lg:grid-cols-2 gap-10 max-w-7xl mx-auto px-6">
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.099!2d112.733!3d-7.312!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbbccdd1b!2sUniversitas%20Negeri%20Surabaya%20Kampus%20Ketintang!5e0!3m2!1sid!2sid!4v1699999999999" 
                    width="100%" height="500" class="border-0" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
            <div>
                <img src="{{ asset('uassssssssss/public/gambar/produk/apotik.jpg') }}" alt="Apotek Sehatku" class="w-full h-full object-cover rounded-3xl shadow-2xl">
            </div>
        </div>

        <!-- FOOTER TENTANG KAMI -->
        <div class="mt-16 text-center py-10 bg-gradient-to-r from-green-600 to-teal-700 text-white">
            <p class="text-3xl font-bold">Apotek Sehatku</p>
            <p class="text-xl mt-2">Sejak 2015 • Melayani dengan Hati</p>
        </div>
    </div>

    <!-- KERANJANG -->
    <div id="keranjang" class="halaman">
        <h2 class="text-5xl font-bold text-center my-16">Keranjang Belanja</h2>
        <div class="bg-white rounded-3xl shadow-2xl p-12 max-w-4xl mx-auto">
            <div id="listKeranjang" class="space-y-6"></div>
            <div class="border-t-4 border-green-600 pt-8 text-right mt-10">
                <p class="text-4xl font-bold text-green-600">Total: Rp <span id="totalHarga">0</span></p>
                <button onclick="checkout()" class="mt-8 bg-green-600 hover:bg-green-700 text-white px-16 py-6 rounded-xl text-2xl font-bold">
                    Checkout via WhatsApp
                </button>
            </div>
        </div>
    </div>

    <!-- KONTAK — HANYA MAPS + FORM SARAN  -->
    <div id="kontak" class="halaman">
        <div class="text-center py-16">
            <h2 class="text-6xl font-bold text-gray-800 mb-4">Kontak Kami</h2>
            <p class="text-2xl text-gray-600">Kami siap melayani Anda kapan saja</p>
        </div>

        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12">
            <!-- MAPS -->
            <div>
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.099!2d112.733!3d-7.312!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbbccdd1b!2sUniversitas%20Negeri%20Surabaya%20Kampus%20Ketintang!5e0!3m2!1sid!2sid!4v1699999999999" 
                    width="100%" height="560" class="rounded-3xl shadow-2xl border-8 border-white" 
                    allowfullscreen="" loading="lazy">
                </iframe>
            </div>

            <!-- FORM + INFO KONTAK -->
            <div class="space-y-10">
                <div class="bg-gradient-to-br from-green-600 to-teal-700 text-white p-10 rounded-3xl shadow-2xl text-center">
                    <h3 class="text-4xl font-bold mb-8">Hubungi Kami</h3>
                    <p class="text-xl mb-4"><i class="fas fa-map-marker-alt mr-4"></i> Jl. Kesehatan No. 1927 - Surabaya</p>
                    <p class="text-xl mb-4"><i class="fas fa-phone mr-4"></i> 0821-3523-51690</p>
                    <p class="text-xl mb-8"><i class="fas fa-envelope mr-4"></i> apoteksehatku@gmail.com</p>
                    <a href="https://wa.me/62821352351690" class="bg-white text-green-600 hover:bg-gray-100 font-bold py-5 px-16 rounded-full text-2xl inline-block">
                        Chat WhatsApp
                    </a>
                </div>

                <div class="bg-white p-10 rounded-3xl shadow-2xl">
                    <h3 class="text-3xl font-bold text-center mb-8">Kirim Kritik & Saran</h3>
                    <form class="space-y-6">
                        <input type="text" placeholder="Nama Lengkap" required class="w-full p-5 rounded-xl border-2 text-lg">
                        <input type="text" placeholder="No. WhatsApp / Email" required class="w-full p-5 rounded-xl border-2 text-lg">
                        <textarea rows="6" placeholder="Tulis pesan Anda..." required class="w-full p-5 rounded-xl border-2 text-lg"></textarea>
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-5 rounded-xl text-2xl">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</main>

<!-- MODAL LOGIN & SCRIPT -->
<div id="loginModal" class="fixed inset-0 bg-black bg-opacity-60 hidden flex items-center justify-center z-50">
    <div class="bg-white p-12 rounded-3xl shadow-2xl max-w-md w-full">
        <h3 class="text-3xl font-bold text-center mb-10 text-green-600">Login Pelanggan</h3>
        <input type="email" id="email" placeholder="Email" class="w-full p-5 mb-6 rounded-xl border text-lg">
        <input type="password" id="password" placeholder="Password" class="w-full p-5 mb-8 rounded-xl border text-lg">
        <button onclick="login()" class="w-full bg-green-600 hover:bg-green-700 text-white py-5 rounded-xl font-bold text-xl">Masuk</button>
        <button onclick="document.getElementById('loginModal').classList.add('hidden')" class="w-full mt-4 bg-gray-500 hover:bg-gray-600 text-white py-5 rounded-xl font-bold text-xl">Batal</button>
    </div>
</div>

<script>
// NAVIGASI
function pindah(id) {
    document.querySelectorAll('.halaman').forEach(h => h.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    document.querySelectorAll('header button[onclick^="pindah"]').forEach(btn => {
        btn.classList.remove('bg-green-600', 'text-white');
        btn.classList.add('bg-gray-200', 'hover:bg-green-600', 'hover:text-white');
    });
    event.target.classList.remove('bg-gray-200');
    event.target.classList.add('bg-green-600', 'text-white');
}

// KERANJANG, LOGIN, LOGOUT 
let keranjang = JSON.parse(localStorage.getItem("apotek_keranjang") || "[]");
function tambahKeKeranjang(nama, harga) {
    keranjang.push({nama, harga});
    localStorage.setItem("apotek_keranjang", JSON.stringify(keranjang));
    document.getElementById("cartCount").textContent = keranjang.length;
    updateKeranjangList();
    alert(nama + " ditambahkan!");
}
function updateKeranjangList() {
    const list = document.getElementById("listKeranjang");
    let total = 0;
    if (keranjang.length === 0) list.innerHTML = "<p class='text-center text-gray-500 py-20 text-2xl'>Keranjang kosong</p>";
    else {
        list.innerHTML = "";
        keranjang.forEach((item, i) => {
            total += item.harga;
            list.innerHTML += `<div class="flex justify-between items-center py-6 border-b-2">
                <span class="text-xl">${i+1}. ${item.nama}</span>
                <span class="font-bold text-green-600">Rp ${item.harga.toLocaleString()}</span>
                <button onclick="hapusItem(${i})" class="text-red-600 ml-8 font-bold">Hapus</button>
            </div>`;
        });
    }
    document.getElementById("totalHarga").textContent = total.toLocaleString();
    document.getElementById("cartCount").textContent = keranjang.length;
}
function hapusItem(i) { keranjang.splice(i,1); localStorage.setItem("apotek_keranjang", JSON.stringify(keranjang)); updateKeranjangList(); }
function checkout() {
    if (keranjang.length === 0) return alert("Keranjang kosong!");
    let msg = "Halo Apotek Sehatku!%0ASaya mau pesan:%0A%0A"; let total = 0;
    keranjang.forEach((item, i) => { msg += `${i+1}. ${item.nama} - Rp ${item.harga.toLocaleString()}%0A`; total += item.harga; });
    msg += `%0ATotal: Rp ${total.toLocaleString()}%0A%0ATerima kasih!`;
    window.open("https://wa.me/62821352351690?text=" + msg);
    keranjang = []; localStorage.removeItem("apotek_keranjang"); updateKeranjangList();
}
function bukaLogin() { localStorage.getItem("user_login") ? logout() : document.getElementById("loginModal").classList.remove("hidden"); }
function login() {
    if (document.getElementById("email").value === "user@apotek.com" && document.getElementById("password").value === "123456") {
        localStorage.setItem("user_login", "user"); alert("Login berhasil!"); document.getElementById("loginModal").classList.add("hidden"); updateAuthButton();
    } else alert("Email: user@apotek.com | Password: 123456");
}
function logout() { if(confirm("Yakin logout?")) { localStorage.removeItem("user_login"); alert("Logout berhasil!"); updateAuthButton(); } }
function updateAuthButton() {
    const btn = document.getElementById("authButton");
    if (localStorage.getItem("user_login")) { btn.textContent = "Logout"; btn.onclick = logout; }
    else { btn.textContent = "Login"; btn.onclick = bukaLogin; }
}
document.addEventListener("DOMContentLoaded", () => { updateKeranjangList(); updateAuthButton(); });
</script>

</body>
</html>