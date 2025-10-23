<?php include "database.php" ?>

<?php 

$error = [];

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $cek = $db -> query("SELECT * FROM user WHERE username = '$username'");
    if ($cek -> num_rows > 0) {
        die("Username sudah digunakan");
    }

    $sql = "INSERT INTO user (username, password) VALUES ('$username', '$password')";

    if ($db -> query($sql)) {
    echo "Data berhasil";
    } else {
        die("gagal menyimpan data");
    }
    
}

 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="header">
        <h3>Belajar Database & PHP</h3>
    </div>
    <h3>Daftar Akun</h3>
    <form action="register.php" method="post">
        <div class="input">
            <input type="text" name="username" id="username" placeholder="username" value="<?= $username ?? '' ?>">
            <span class='errors'><?= $error['username'] ?? '' ?></span>
        </div>

        <div class="input">
            <input type="password" name="password" id="password" placeholder="password" value="<?= $password ?? '' ?>">
            <span class='errors'><?= $error['password'] ?? '' ?></span>
        </div>
        <button type="submit" name="register">daftar sekarang</button>
        <a href="index.php"><=kembali ke home</a>
    </form>
</body>
</html>