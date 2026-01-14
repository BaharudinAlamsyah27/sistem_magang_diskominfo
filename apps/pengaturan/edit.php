<?php
session_start();
if (isset($_POST['ubah_aplikasi'])) {
    include '../../config/database.php';
    
    function input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        mysqli_query($kon, "START TRANSACTION");

        // Cek apakah ID tersedia
        if (!isset($_POST["id"]) || empty($_POST["id"])) {
            echo "<script>alert('Terjadi kesalahan, ID tidak ditemukan!'); window.history.back();</script>";
            exit();
        }

        $id_site = $_POST["id"];
        $nama_instansi = input($_POST["nama_instansi"]);
        $pimpinan = input($_POST["pimpinan"]);
        $pembimbing = input($_POST["pembimbing"]);
        $no_telp = input($_POST["no_telp"]);
        $alamat = input($_POST["alamat"]);
        $website = input($_POST["website"]);
        $logo_sebelumnya = input($_POST["logo_sebelumnya"]);

        $sql = ""; // Pastikan $sql terdefinisi sebelum digunakan

        // Cek apakah file logo diunggah
        if (isset($_FILES['logo']) && $_FILES['logo']['name'] != '') {
            $logo = $_FILES['logo']['name'];
            $ekstensi_diperbolehkan = array('png', 'jpg', 'jpeg');
            $x = explode('.', $logo);
            $ekstensi = strtolower(end($x));
            $ukuran = $_FILES['logo']['size'];
            $file_tmp = $_FILES['logo']['tmp_name'];    

            if (in_array($ekstensi, $ekstensi_diperbolehkan)) {
                move_uploaded_file($file_tmp, 'logo/' . $logo);

                // Hapus logo sebelumnya jika ada
                if (!empty($logo_sebelumnya) && file_exists("logo/" . $logo_sebelumnya)) {
                    unlink("logo/" . $logo_sebelumnya);
                }

                $sql = "UPDATE tbl_site SET
                        nama_instansi='$nama_instansi',
                        pimpinan='$pimpinan',
                        pembimbing='$pembimbing',
                        no_telp='$no_telp',
                        alamat='$alamat',
                        website='$website',
                        logo='$logo'
                        WHERE id_site='$id_site'";
            } else {
                echo "<script>alert('Format file tidak valid! Hanya PNG, JPG, JPEG yang diperbolehkan.'); window.history.back();</script>";
                exit();
            }
        }

        // Jika logo tidak diunggah, tetap jalankan update
        if (empty($sql)) {
            $sql = "UPDATE tbl_site SET
                    nama_instansi='$nama_instansi',
                    pimpinan='$pimpinan',
                    pembimbing='$pembimbing',
                    no_telp='$no_telp',
                    alamat='$alamat',
                    website='$website'
                    WHERE id_site='$id_site'";
        }

        // **Eksekusi query hanya jika `$sql` tidak kosong**
        $update_profil_aplikasi = mysqli_query($kon, $sql);

        if ($update_profil_aplikasi) {
            mysqli_query($kon, "COMMIT");
            header("Location:../../index.php?page=pengaturan&edit=berhasil");
            exit();
        } else {
            mysqli_query($kon, "ROLLBACK");
            echo "<script>alert('Gagal mengupdate data!'); window.history.back();</script>";
            exit();
        }
    }
}
?>
