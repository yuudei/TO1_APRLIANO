<?php
session_start();
require 'db_connect.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!$username || !$email || !$password) $errors[] = "Semua field wajib diisi.";
    if ($password !== $password2) $errors[] = "Password dan konfirmasi tidak sama.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";

    if (empty($errors)) {
        $stmt = $mysqli->prepare("SELECT id_user FROM users WHERE username=? OR email=? LIMIT 1");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Username atau email sudah terdaftar.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $mysqli->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
            $ins->bind_param("sss", $username, $hash, $email);
            if ($ins->execute()) {
                $id = $ins->insert_id;
                $_SESSION['user'] = ['id_user'=>$id, 'username'=>$username, 'is_admin'=>0];
                header('Location: index.php');
                exit;
            } else {
                $errors[] = "Gagal registrasi: ".$mysqli->error;
            }
        }
    }
}
?>
<!doctype html>
<html><head>
  <meta charset="utf-8"><title>Register</title>
  <link rel="stylesheet" href="css/style.css">
</head><body>
  <main class="auth">
    <h2>Register</h2>
    <?php if($errors): foreach($errors as $e): ?>
      <div class="err"><?=htmlspecialchars($e)?></div>
    <?php endforeach; endif; ?>
    <form method="post">
      <label>Username <input name="username" required></label>
      <label>Email <input name="email" type="email" required></label>
      <label>Password <input name="password" type="password" required></label>
      <label>Confirm Password <input name="password2" type="password" required></label>
      <button type="submit">Register</button>
    </form>
    <p><a href="login.php">Sudah punya akun? Login</a></p>
  </main>
</body></html>
