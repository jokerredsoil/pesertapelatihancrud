<?php
if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "admin") {
        header("location:biodata.php");
        exit();
    } else {
        include 'templates/header.php';
        echo "<div class='container mt-5'><div class='alert alert-danger text-center shadow-sm'>";
        echo "<h4 class='alert-heading'>Akses Ditolak!</h4>";
        echo "<p>Username atau password yang Anda masukkan salah.</p><hr>";
        echo "<a href='index.php' class='btn btn-danger btn-sm'>Kembali ke Halaman Login</a>";
        echo "</div></div>";
        include 'templates/footer.php';
        exit();
    }
}
?>