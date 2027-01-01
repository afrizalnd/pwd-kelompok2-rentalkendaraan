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


//update user
const formEditUser = document.getElementById("form-edit-user");
if (formEditUser) {
    formEditUser.addEventListener("submit", function (event) {
        const elUsername   = document.getElementById("username");
        const elNama       = document.getElementById("nama_lengkap");
        const username     = elUsername.value.trim();
        const nama         = elNama.value.trim();
        const usernameAwal = elUsername.getAttribute("data-awal");
        const namaAwal     = elNama.getAttribute("data-awal");
        const passwordLama = document.getElementById("password_lama").value;
        const passwordBaru = document.getElementById("password_baru").value;

        const ubahProfil   = (username !== usernameAwal || nama !== namaAwal);
        const ubahPassword = (passwordLama !== "" || passwordBaru !== "");

        if (username === "" || nama === "") {
            event.preventDefault();
            tampilkanPesanError("Username dan nama lengkap wajib diisi!");
            return;
        }
        if (username.indexOf(" ") !== -1) {
            event.preventDefault();
            tampilkanPesanError("Username tidak boleh mengandung spasi!");
            return;
        }
        if (username.length > 50) {
            event.preventDefault();
            tampilkanPesanError("Username maksimal 50 karakter!");
            return;
        }
        if (nama.length > 100) {
            event.preventDefault();
            tampilkanPesanError("Nama lengkap maksimal 100 karakter!");
            return;
        }

        if (ubahPassword) {
            if (passwordLama === "" || passwordBaru === "") {
                event.preventDefault();
                tampilkanPesanError("Password lama dan password baru wajib diisi jika ingin mengganti password!");
                return;
            }
            if (passwordBaru.length < 6) {
                event.preventDefault();
                tampilkanPesanError("Password baru minimal 6 karakter!");
                return;
            }
            if (passwordBaru === passwordLama) {
                event.preventDefault();
                tampilkanPesanError("Password baru tidak boleh sama dengan password lama!");
                return;
            }
        }

        if (!ubahProfil && !ubahPassword) {
            event.preventDefault();
            tampilkanPesanError("Tidak ada perubahan data yang dilakukan.");
            return;
        }

        let pesanKonfirmasi = "Apakah Anda yakin ingin menyimpan perubahan data akun ini?";
        if (ubahProfil && ubahPassword) {
            pesanKonfirmasi = "Apakah Anda yakin ingin menyimpan perubahan profil dan password akun ini?";
        } else if (ubahPassword) {
            pesanKonfirmasi = "Apakah Anda yakin ingin mengubah password akun ini?";
        }

        if (!confirm(pesanKonfirmasi)) {
            event.preventDefault();
        }
    });
}