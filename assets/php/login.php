<?php

session_start();

include 'koneksi.php';

    if(isset($_POST['login'])){
            $username = $_POST['username'];
            $password = $_POST['password'];

            $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
            $cek = mysqli_num_rows($query);

            if($cek > 0){
                $_SESSION['username'] = $username;
                echo "<script>alert('Login Berhasil'); window.location='dashboard.php';</script>";
            } else {
                echo "<script>alert('Login Gagal');</script>";
            }
    }
?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <br><br>
        <input type="password" name="password" placeholder="Password" required>
        <br><br>
        <button type="submit" name="login">Login</button>
    </form>