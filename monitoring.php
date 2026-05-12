<?php
include 'koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
}

$user_id = $_SESSION['id'];

$query = mysqli_query($conn,
"SELECT * FROM monitoring WHERE user_id='$user_id'");
?>

<link rel="stylesheet" href="assets/style.css">

<?php include 'navbar.php'; ?>

<div class="container">

    <div class="card">

        <h2>Data Monitoring</h2>

        <table>

            <tr>
                <th>Lokasi</th>
                <th>Waktu</th>
                <th>Jumlah</th>
                <th>Status</th>
                 <th>Deskripsi</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>

            <?php while($data = mysqli_fetch_assoc($query)){ ?>

            <tr>
                <td><?php echo $data['lokasi_cctv']; ?></td>
                <td><?php echo $data['waktu_monitoring']; ?></td>
                <td><?php echo $data['jumlah_kendaraan']; ?></td>
                <td><?php echo $data['status_kemacetan']; ?></td>
                <td><?php echo $data['deskripsi']; ?></td>
                <td>
                    <a href="uploads/<?php echo $data['foto_bukti']; ?>" target="_blank">
                        Lihat File
                    </a>
                </td>
                <td>
                    <a href="edit_monitoring.php?id=<?php echo $data['id']; ?>">Edit</a>
                    |
                    <a href="hapus_monitoring.php?id=<?php echo $data['id']; ?>">Hapus</a>
                </td>
            </tr>

            <?php } ?>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>