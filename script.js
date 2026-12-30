// BAGIAN UMUM, LOGIN, & KELOLA AKUN (Afrizal)
function formatRupiah(angka) {
    return "Rp " + Number(angka).toLocaleString("id-ID");
}

function tampilkanPesanError(pesan) {
    const kotakPesan = document.getElementById("pesan-js");
    if (kotakPesan) {
        kotakPesan.textContent = pesan;
        kotakPesan.style.display = "block";
    }
}

const formLogin = document.getElementById("form-login");
if (formLogin) {
    formLogin.addEventListener("submit", function (event) {
        const username = document.getElementById("username").value.trim();
        const password = document.getElementById("password").value;

        if (username === "" || password === "") {
            event.preventDefault();
            tampilkanPesanError("Username dan password wajib diisi!");
        }
    });
}

const formUser = document.getElementById("form-user");
if (formUser) {
    formUser.addEventListener("submit", function (event) {
        const username = document.getElementById("username").value.trim();
        const nama     = document.getElementById("nama_lengkap").value.trim();
        const password = document.getElementById("password").value;
        const role     = document.getElementById("role").value;

        if (username === "" || nama === "" || role === "") {
            event.preventDefault();
            tampilkanPesanError("Username, nama lengkap, dan role wajib diisi!");
            return;
        }
        if (username.indexOf(" ") !== -1) {
            event.preventDefault();
            tampilkanPesanError("Username tidak boleh mengandung spasi!");
            return;
        }
        if (password.length < 6) {
            event.preventDefault();
            tampilkanPesanError("Password wajib diisi minimal 6 karakter!");
            return;
        }
    });
}

// dzakwan

const formKendaraan = document.getElementById("form-kendaraan");
if (formKendaraan) {
    formKendaraan.addEventListener("submit", function (event) {
        const elPlat  = document.getElementById("plat_nomor");
        const elNama  = document.getElementById("nama_kendaraan");
        const elJenis = document.getElementById("jenis");
        const elHarga = document.getElementById("harga_per_hari");
        const stok    = document.getElementById("stok").value.trim();

        if (!elPlat.readOnly) {
            const plat  = elPlat.value.trim();
            const nama  = elNama.value.trim();
            const jenis = elJenis.value;
            const harga = elHarga.value.trim();

            if (plat === "" || nama === "" || jenis === "") {
                event.preventDefault();
                tampilkanPesanError("Plat nomor, nama kendaraan, dan jenis wajib diisi!");
                return;
            }

            if (harga === "" || Number(harga) <= 0) {
                event.preventDefault();
                tampilkanPesanError("Harga sewa per hari harus lebih dari 0!");
                return;
            }
        }

        if (stok === "") {
            event.preventDefault();
            tampilkanPesanError("Status stok wajib dipilih!");
            return;
        }
    });
}