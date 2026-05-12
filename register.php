<?php
include 'koneksi.php';

$error = "";

if(isset($_POST['register'])){

    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    if(empty($nama) || empty($email) || empty($password)){
        $error = "Semua field wajib diisi";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Format email tidak valid";
    }
    elseif(strlen($password) < 6){
        $error = "Password minimal 6 karakter";
    }
    else {
        $password = md5($password);

        $query = mysqli_query($conn, "INSERT INTO users(nama,email,password)
        VALUES('$nama','$email','$password')");

        if($query){
            header("Location: login.php");
        }
    }
}
?>
<link rel="stylesheet" href="assets/style.css">

<div class="container">
    <div class="card">
        <h2>Register</h2>

        <p style="color:red;">
            <?php echo $error; ?>
        </p>

        <form method="POST">
            <input type="text" name="nama" placeholder="Nama">
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">
            <button type="submit" name="register">Register</button>
        </form>

        <p>
            Sudah punya akun?
            <a href="login.php">Login</a>
        </p>
    </div>
</div>