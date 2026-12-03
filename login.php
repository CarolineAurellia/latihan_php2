<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

//check jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit;
}

$pesan = "";

//check apakah ada request dengan method POST yang dilakukan
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ambil nilai input
    $userInput = trim($_POST['user'] ?? '');
    $passInput = trim($_POST['pass'] ?? '');

    // VALIDASI SISI SERVER (wajib, tidak bisa dimatikan oleh user)
    if ($userInput == "") {

        // Cek username kosong
        $pesan = "Username tidak boleh kosong!";

    } elseif ($passInput == "") {

        // Cek password kosong
        $pesan = "Password tidak boleh kosong!";

    } else {

        $username = $userInput;
        $password = md5($passInput); //menggunakan fungsi enkripsi md5 supaya sama dengan password yang tersimpan di database

        //prepared statement
        $stmt = $conn->prepare("SELECT *
                                FROM user
                                WHERE username=? AND password=?");

        //parameter binding
        $stmt->bind_param("ss", $username, $password); //username string dan password string

        //database executes the statement
        $stmt->execute();

        //menampung hasil eksekusi
        $hasil = $stmt->get_result();

        //mengambil baris dari hasil sebagai array asosiatif
        $row = $hasil->fetch_array(MYSQLI_ASSOC);

        $stmt->close();

        //check apakah ada baris hasil data user yang cocok
        if (!empty($row)) {
            $_SESSION['username'] = $username; //simpan variable username dalam session

            //jika data ada (berhasil), alihkan ke halaman admin
            header("location:admin.php");
            exit;
        } else {
            //jika data tidak ada (gagal), tetap di halaman login
            header("location:login.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | My Daily Journal</title>
    <link rel="icon" href="img/logo.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-danger-subtle">

    <div class="container min-vh-100 d-flex justify-content-center align-items-center">

        <div class="row justify-content-center w-100">

            <div class="col-12 col-sm-10 col-md-6 col-lg-5 col-xl-4">

                <div class="card shadow-lg border-0 rounded-4">

                    <div class="card-body p-4 p-md-5">

                        <div class="text-center mb-4">

                            <i class="bi bi-journal-heart display-3 text-danger"></i>

                            <h3 class="fw-bold text-danger mt-3">
                                My Daily Journal
                            </h3>

                            <p class="text-secondary">
                                Silakan login ke akun Anda
                            </p>

                        </div>

                        <!-- pesan validasi dari sisi server -->
                        <?php if ($pesan != ""): ?>
                            <div class="alert alert-warning text-center">
                                <?= htmlspecialchars($pesan) ?>
                            </div>
                        <?php endif; ?>

                        <!-- action="" : data dikirim ke halaman ini sendiri, method="post" : data dikirim lewat body request -->
                        <form action="" method="post" id="loginForm">

                            <div class="mb-3">

                                <label for="user" class="form-label fw-semibold">
                                    Username
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">
                                        <i class="bi bi-person"></i>
                                    </span>

                                    <input
                                        type="text"
                                        class="form-control"
                                        name="user"
                                        id="user"
                                        placeholder="Masukkan username"
                                    >

                                </div>

                            </div>

                            <div class="mb-4">

                                <label for="pass" class="form-label fw-semibold">
                                    Password
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>

                                    <input
                                        type="password"
                                        class="form-control"
                                        name="pass"
                                        id="pass"
                                        placeholder="Masukkan password"
                                    >

                                </div>

                            </div>

                            <button
                                type="submit"
                                class="btn btn-danger w-100 rounded-3 py-2"
                            >
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                Login
                            </button>

                        </form>

                        <div class="text-center mt-4">

                            <small class="text-secondary">
                                My Daily Journal &copy; 2026
                            </small>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- VALIDASI SISI CLIENT (validasi awal sebelum data dikirim ke server) -->
    <script>
        document.getElementById("loginForm").addEventListener("submit", function (event) {
            const user = document.getElementById("user").value.trim();
            const pass = document.getElementById("pass").value.trim();

            // Cek username kosong
            if (user === "") {
                alert("Username tidak boleh kosong!");
                event.preventDefault(); // stop submit (stop kirim data dari form ke server)
                return;
            }

            // Cek password kosong
            if (pass === "") {
                alert("Password tidak boleh kosong!");
                event.preventDefault(); // stop submit (stop kirim data dari form ke server)
                return;
            }

            // Jika lolos semua validasi, form akan submit (kirim data dari form ke server)
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
