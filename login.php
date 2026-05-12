<?php
include 'koneksi.php';

$error = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $query = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email' AND password='$password'");

    $data = mysqli_fetch_assoc($query);

    if($data){

        $_SESSION['id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];

        header("Location: dashboard.php");
    }
    else {
        $error = "Login gagal";
    }
}
?>
<link rel="stylesheet" href="assets/style.css">

<div class="container">
    <div class="card">

        <h2>Login</h2>

        <p style="color:red;">
            <?php echo $error; ?>
        </p>

        <form method="POST">
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Password">
            <button type="submit" name="login">Login</button>
        </form>

        <p>
            Belum punya akun?
            <a href="register.php">Register</a>
        </p>

    </div>
</div>