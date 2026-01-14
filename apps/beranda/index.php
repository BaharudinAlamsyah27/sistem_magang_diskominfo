<div class="row">
    <ol class="breadcrumb">
        <li><a href="index.php?page=beranda">
                <em class="fa fa-home"></em>
            </a></li>
        <li class="active">Beranda</li>
    </ol>
</div>
<!--/.row-->
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">Beranda</div>
            <div class="panel-body">

            <!--Menampilkan Nama Pengguna Sesuai Level -->
            <?php if ($_SESSION['level']=='Admin' or $_SESSION['level']=='Admin'):?>
                <h3>Senang menyambut Anda,  <?php echo  $_SESSION["nama_admin"]; ?>.</h3>
            <?php endif; ?>
            <?php if ($_SESSION['level']=='Mahasiswa' or $_SESSION['level']=='mahasiswa'):?>
                <h3>Senang menyambut Anda, <?php echo  $_SESSION["nama_mahasiswa"]; ?>.</h3>
            <?php endif; ?>
            <!-- Menampilkan Nama Pengguna Sesuai Level -->

            <!-- Mengambil data table tbl_site -->
            <?php 
                //Mengambil profil aplikasi
                //Mengubungkan database
                include 'config/database.php';
                $query = mysqli_query($kon, "select * from tbl_site limit 1");    
                $row = mysqli_fetch_array($query);
            ?>
            <!-- Menhambil data table tbl_site -->

            <!-- Info Aplikasi -->
            <p>Selamat datang di Platform Web Absensi dan Catatan Kegiatan Harian Mahasiswa.
Aplikasi ini dirancang untuk memfasilitasi Mahasiswa Praktik Kerja Lapangan (PKL) di Dinkominfotik Brebes dalam melakukan pencatatan kehadiran serta mendokumentasikan aktivitas harian secara daring.
Dengan adanya sistem ini, diharapkan setiap mahasiswa PKL dapat menjalankan proses absensi dan pelaporan kegiatan harian dengan lebih mudah, efisien, dan terorganisir.</p>
            <!-- Info Aplikasi -->
            
            </div>
        </div>
    </div>
</div>