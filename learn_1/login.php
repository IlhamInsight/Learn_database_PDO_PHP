<?php include "database.php" ?>

<?php

    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $sql = "SELECT $ FROM user WHERE username = '$username' AND password = '$password'";

        $result = $db -> query($sql);

        if ($result -> num_rows > 0) {
            echo "akun ditemukan";
        } else {
            echo "akun tidak ditemukan";
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <div class="header">
        <h3>Belajar Database & PHP</h3>
    </div>
    <h3>Masuk Akun</h3>
    <form action="login.php" method="post">
        <input type="text" name="username" id="username" placeholder="username">
        <input type="password" name="password" id="password" placeholder="password">
        <button type="submit" name="login">masuk sekarang</button>
        <a href="index.php"><=kembali ke home</a>
    </form>
</body>
</html>