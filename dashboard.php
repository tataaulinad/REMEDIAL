<?php
include 'koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
}

$user_id = $_SESSION['id'];

$total = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM monitoring WHERE user_id='$user_id'"));

$lancar = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM monitoring WHERE status_kemacetan='Lancar' AND user_id='$user_id'"));

$padat = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM monitoring WHERE status_kemacetan='Padat' AND user_id='$user_id'"));

$macet = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM monitoring WHERE status_kemacetan='Macet' AND user_id='$user_id'"));
?>

<link rel="stylesheet" href="assets/style.css">

<?php include 'navbar.php'; ?>

<div class="container">

    <div class="card">
        <h2>Dashboard</h2>
        <p>Selamat datang, <?php echo $_SESSION['nama']; ?></p>
    </div>

    <div class="card">
        <h3>Total Monitoring : <?php echo $total; ?></h3>
        <h3>Lancar : <?php echo $lancar; ?></h3>
        <h3>Padat : <?php echo $padat; ?></h3>
        <h3>Macet : <?php echo $macet; ?></h3>
    </div>

</div>
<?php include 'footer.php'; ?>