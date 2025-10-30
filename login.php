<?php
session_start();
require 'db_connect.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
     $password = $_POST['password'] ?? '';
     if (!$username || !$password) $err = "Isi username & password.";
     else {
         $stmt = $mysqli->prepare("SELECT id_user, username, password, is_admin FROM users WHERE username=? LIMIT 1");
         $stmt->bind_param("s", $username);
         $stmt->execute();
         $res = $stmt->get_result();
         if ($u = $res->fetch_assoc()) {
            if (password_verify($password, $u['password'])) {
                $_SESSION['user'] = ['id_user'=>$u['id_user'], 'username'=>$u['username'], 'is_admin'=>$u['is_admin']];
                header('Location: index.php'); exit;
            } else $err = "Username atau password salah.";
        } else $err = "Username atau password salah.";
    }
}
?>
<!doctype html>
<html><head>
  <meta charset="utf-8"><title>Login</title>
  <link rel="stylesheet" href="css/style.css">
</head><body>
  <main class="auth">
    <h2>Login</h2>
    <?php if($err): ?><div class="err"><?=htmlspecialchars($err)?></div><?php endif; ?>
    <form method="post">
      <label>Username <input name="username" required></label>
      <label>Password <input name="password" type="password" required></label>
      <button type="submit">Login</button>
    </form>
    <p><a href="register.php">Belum Punya Akun? Register</a></p>
    </main>
</head>
<body>
    
</body>
</html>