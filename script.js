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

const formTransaksi = document.getElementById("form-transaksi");
if (formTransaksi) {
    const tbodyItem      = document.getElementById("tbody-item");
    const btnTambahBaris = document.getElementById("btn-tambah-baris");
    const tampilTotal    = document.getElementById("tampil-total");

    function hitungTotalTransaksi() {
        let grandTotal = 0;
        const semuaBaris = tbodyItem.querySelectorAll(".baris-item");

        for (let i = 0; i < semuaBaris.length; i++) {
            const baris       = semuaBaris[i];
            const selectKend  = baris.querySelector(".pilih-kendaraan");
            const inputJumlah = baris.querySelector(".input-jumlah");
            const tampilHarga = baris.querySelector(".tampil-harga");
            const tampilSub   = baris.querySelector(".tampil-subtotal");

            const opsiAktif = selectKend.options[selectKend.selectedIndex];
            const harga     = Number(opsiAktif.getAttribute("data-harga")) || 0;
            const jumlah    = Number(inputJumlah.value) || 0;
            const subtotal  = harga * (jumlah > 0 ? jumlah : 0);

            tampilHarga.value = formatRupiah(harga);
            tampilSub.value   = formatRupiah(subtotal);
            grandTotal       += subtotal;
        }

        tampilTotal.textContent = formatRupiah(grandTotal);
    }

    function pasangEventBaris(baris) {
        const selectKend  = baris.querySelector(".pilih-kendaraan");
        const inputJumlah = baris.querySelector(".input-jumlah");
        const btnHapus    = baris.querySelector(".btn-hapus-baris");

        selectKend.addEventListener("change", hitungTotalTransaksi);
        inputJumlah.addEventListener("input", hitungTotalTransaksi);

        btnHapus.addEventListener("click", function () {
            const jumlahBaris = tbodyItem.querySelectorAll(".baris-item").length;
            if (jumlahBaris <= 1) {
                tampilkanPesanError("Minimal harus ada 1 baris kendaraan dalam transaksi.");
                return;
            }
            baris.remove();
            hitungTotalTransaksi();
        });
    }

    const barisPertama = tbodyItem.querySelector(".baris-item");
    pasangEventBaris(barisPertama);
    hitungTotalTransaksi();

    btnTambahBaris.addEventListener("click", function () {
        const barisBaru = barisPertama.cloneNode(true);
        barisBaru.querySelector(".pilih-kendaraan").value = "";
        barisBaru.querySelector(".input-jumlah").value    = 1;
        barisBaru.querySelector(".tampil-harga").value    = "Rp 0";
        barisBaru.querySelector(".tampil-subtotal").value = "Rp 0";

        tbodyItem.appendChild(barisBaru);
        pasangEventBaris(barisBaru);
        hitungTotalTransaksi();
    });

    formTransaksi.addEventListener("submit", function (event) {
        const tanggal = document.getElementById("tanggal_sewa").value.trim();
        const penyewa = document.getElementById("nama_penyewa").value.trim();
        const noHp    = document.getElementById("no_hp_penyewa").value.trim();

        if (tanggal === "" || penyewa === "" || noHp === "") {
            event.preventDefault();
            tampilkanPesanError("Tanggal sewa, nama penyewa, dan nomor HP wajib diisi!");
            return;
        }

        if (isNaN(noHp) || noHp.length < 10) {
            event.preventDefault();
            tampilkanPesanError("Nomor HP harus berupa angka minimal 10 digit!");
            return;
        }

        const semuaBaris   = tbodyItem.querySelectorAll(".baris-item");
        const sudahDipilih = [];

        for (let i = 0; i < semuaBaris.length; i++) {
            const idK = semuaBaris[i].querySelector(".pilih-kendaraan").value;
            const jml = Number(semuaBaris[i].querySelector(".input-jumlah").value);

            if (idK === "") {
                event.preventDefault();
                tampilkanPesanError("Baris ke-" + (i + 1) + ": silakan pilih kendaraan terlebih dahulu!");
                return;
            }
            if (sudahDipilih.indexOf(idK) !== -1) {
                event.preventDefault();
                tampilkanPesanError("Baris ke-" + (i + 1) + ": kendaraan yang sama tidak boleh dipilih dua kali!");
                return;
            }
            sudahDipilih.push(idK);

            if (jml <= 0) {
                event.preventDefault();
                tampilkanPesanError("Baris ke-" + (i + 1) + ": lama sewa tidak boleh 0 atau negatif!");
                return;
            }
        }
    });
}

const btnCetak = document.getElementById("btn-cetak");
if (btnCetak) {
    btnCetak.addEventListener("click", function () {
        window.print();
    });
}
