<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn,
"SELECT * FROM monitoring WHERE id='$id'");

$data = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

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

    $foto = $data['foto_bukti'];
     if($_FILES['foto_bukti']['name'] != ""){

        $foto = $_FILES['foto_bukti']['name'];
        $tmp = $_FILES['foto_bukti']['tmp_name'];

        move_uploaded_file($tmp, 'uploads/'.$foto);
    }

    mysqli_query($conn,
    "UPDATE monitoring SET
    lokasi_cctv='$lokasi',
    waktu_monitoring='$waktu',
    jumlah_kendaraan='$jumlah',
    status_kemacetan='$status',
    deskripsi='$deskripsi',
    foto_bukti='$foto'
    WHERE id='$id'");

    header("Location: monitoring.php");
}
?>

<link rel="stylesheet" href="assets/style.css">

<?php include 'navbar.php'; ?>

<div class="container">

    <div class="card">

        <h2>Edit Monitoring</h2>
           <form method="POST" enctype="multipart/form-data">

            <input type="text" name="lokasi_cctv"
            value="<?php echo $data['lokasi_cctv']; ?>">

            <input type="datetime-local" name="waktu_monitoring"
            value="<?php echo date('Y-m-d\TH:i', strtotime($data['waktu_monitoring'])); ?>">

            <input type="number" name="jumlah_kendaraan"
            value="<?php echo $data['jumlah_kendaraan']; ?>">

            <textarea name="deskripsi"><?php echo $data['deskripsi']; ?></textarea>

            <input type="file" name="foto_bukti">

            <button type="submit" name="update">Update</button>

        </form>

    </div>

</div>