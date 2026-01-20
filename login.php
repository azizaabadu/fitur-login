<?php
session_start();

// Jika sudah login, langsung lempar ke index.php
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validasi sederhana (nanti bisa diganti dengan cek database)
    if ($username === 'admin' && $password === '12345') {
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login System</title>
</head>
<body>
    <h2>Form Login</h2>
    
    <?php if(isset($_GET['pesan'])) { ?>
        <p style="color: red;">Anda harus login terlebih dahulu!</p>
    <?php } ?>

    <?php if($error != "") { ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST" action="">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        <input type="submit" name="submit" value="Login">
    </form>
</body>