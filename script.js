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