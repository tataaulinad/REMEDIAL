<?php
include 'koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
}

$error = "";

if(isset($_POST['simpan'])){

    $lokasi = $_POST['lokasi_cctv'];
    $waktu = $_POST['waktu_monitoring'];
    $jumlah = $_POST['jumlah_kendaraan'];
    $deskripsi = $_POST['deskripsi'];

    if($jumlah >= 0 && $jumlah <= 20){
        $status = "Lancar";
    }
    elseif($jumlah >= 21 && $jumlah <= 50){
        $status = "Padat";
    }
    else {
        $status = "Macet";
    }

    $namaFile = $_FILES['foto_bukti']['name'];
    $tmp = $_FILES['foto_bukti']['tmp_name'];

    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png'];
        if(!in_array($ext, $allowed)){
        $error = "Format file tidak valid";
    }
    else {

        move_uploaded_file($tmp, 'uploads/'.$namaFile);

        $user_id = $_SESSION['id'];

        mysqli_query($conn,
        "INSERT INTO monitoring
        (user_id,lokasi_cctv,waktu_monitoring,jumlah_kendaraan,status_kemacetan,deskripsi,foto_bukti)
        VALUES
        ('$user_id','$lokasi','$waktu','$jumlah','$status','$deskripsi','$namaFile')");

        header("Location: monitoring.php");
    }
}
?>

<link rel="stylesheet" href="assets/style.css">

<?php include 'navbar.php'; ?>

<div class="container">

    <div class="card">

        <h2>Tambah Monitoring</h2>

        <p style="color:red;">
            <?php echo $error; ?>
        </p>

        <form method="POST" enctype="multipart/form-data">

            <input type="text" name="lokasi_cctv" placeholder="Lokasi CCTV" required>

            <input type="datetime-local" name="waktu_monitoring" required>

            <input type="number" name="jumlah_kendaraan" placeholder="Jumlah Kendaraan" required>

            <textarea name="deskripsi" placeholder="Deskripsi"></textarea>

            <input type="file" name="foto_bukti" required>

            <button type="submit" name="simpan">Simpan</button>

        </form>

    </div>

</div>

<?php include 'footer.php'; ?>