<?php 
    // Memulai session
    session_start();
    if (isset($_SESSION["id_pengguna"])) {
        session_unset();
        session_destroy();
    }
    
    $pesan = "";
    function input($data) {
        return htmlspecialchars(stripslashes(trim($data)));
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        include "config/database.php";
        $username = input($_POST["username"]);
        $password = input(md5($_POST["password"])); 

        // Cek admin
        $query_admin = "SELECT * FROM tbl_user p
                        INNER JOIN tbl_admin k ON k.kode_admin=p.kode_pengguna
                        WHERE username='$username' AND password='$password' LIMIT 1";
        $cek_admin = mysqli_query($kon, $query_admin);

        // Cek mahasiswa
        $query_mahasiswa = "SELECT * FROM tbl_user p
                            INNER JOIN tbl_mahasiswa m ON m.kode_mahasiswa=p.kode_pengguna
                            WHERE username='$username' AND password='$password' LIMIT 1";
        $cek_mahasiswa = mysqli_query($kon, $query_mahasiswa);

        if (mysqli_num_rows($cek_admin) > 0) {
            $row = mysqli_fetch_assoc($cek_admin);
            $_SESSION["id_pengguna"] = $row["id_user"];
            $_SESSION["kode_pengguna"] = $row["kode_pengguna"];
            $_SESSION["nama_admin"] = $row["nama"];
            $_SESSION["username"] = $row["username"];
            $_SESSION["level"] = $row["level"];
            $_SESSION["nip"] = $row["nip"];
            header("Location:index.php?page=beranda");
        } else if (mysqli_num_rows($cek_mahasiswa) > 0) {
            $row = mysqli_fetch_assoc($cek_mahasiswa);
            $_SESSION["id_pengguna"] = $row["id_user"];
            $_SESSION["kode_pengguna"] = $row["kode_pengguna"];
            $_SESSION["id_mahasiswa"] = $row["id_mahasiswa"];
            $_SESSION["nama_mahasiswa"] = $row["nama"];
            $_SESSION["username"] = $row["username"];
            $_SESSION["universitas"] = $row["universitas"];
            $_SESSION["level"] = $row["level"];
            $_SESSION["foto"] = $row["foto"];
            $_SESSION["nim"] = $row["nim"];
            header("Location:index.php?page=beranda");
        } else {
            $pesan = "<div class='alert alert-danger'><strong>Error!</strong> Username dan Password Salah.</div>";
        }
    }
?>

<?php
    include 'config/database.php';
    $query = mysqli_query($kon, "SELECT * FROM tbl_site LIMIT 1");
    $row = mysqli_fetch_array($query);
    $nama_instansi = $row['nama_instansi'];
    $logo = $row['logo'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="apps/pengaturan/logo/<?php echo $logo; ?>">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="template/login/css/bootstrap.min.css">
    <link href="template/login/font/" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
    font-family: "Roboto Condensed", sans-serif;
    background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
                url('template/img/dinkominfotik.jpg') no-repeat center center fixed;
    background-size: cover;
    height: 100vh;
}



        .container {
            max-width: 420px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .btn-primary {
            width: 100%;
            display: block;
        }
    </style>

    <title>Login | <?php echo $nama_instansi; ?></title>
</head>

<body>
    <div class="container rounded shadow-lg px-4 py-5 mt-5 bg-white">
        <h1 class="text-center mb-4">Akses Absensi dan Kegiatan</h1>
        <p class="text-center">Silakan masuk ke akun Anda terlebih dahulu</p>
        <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" name="username" id="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" name="password" id="password" required>
            </div>
            <?php echo $pesan; ?>
            <button type="submit" name="submit" class="btn btn-primary w-75 btn-block mx-auto">Masuk</button>
        </form>
    </div>
</body>
</html>
