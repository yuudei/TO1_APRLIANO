<?php
session_start();
require 'db_connect.php';
if (!isset($_SESSION['user'])) {
  header('Location: login.php'); exit;
}
$id_user = $_SESSION['user']['id_user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['update'])) {
    foreach($_POST['qty'] as $id_cart => $q) {
      $q = max(1,intval($q));
      $stmt = $mysqli->prepare("UPDATE carts SET quantity=? WHERE id_cart=? AND id_user=?");
      $stmt->bind_param("iii",$q, $id_cart, $id_user);
      $stmt->execute();
    }
  } elseif (isset($_POST['remove'])) {
    $id_cart = intval($_POST['remove']);
    $stmt = $mysqli->prepare("DELETE FROM carts WHERE id_cart=? AND id_user=?");
    $stmt->bind_param("ii",$id_cart, $id_user);
    $stmt->execute();
  }
  header('Location: cart.php'); exit;
}

$res = $mysqli->prepare("SELECT c.id_cart, c.quantity, p.* FROM carts c JOIN products p ON c.id_product=p.id_product WHERE c.id_user=?");
$res->bind_param("i", $id_user);
$res->execute();
$result = $res->get_result();
$items = $result->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html><head>
  <meta charset="utf-8"><title>Cart</title>
  <link rel="stylesheet" href="css/style.css">
</head><body>
  <header class="topbar"><a href="index.php">Home</a>   <a href="logout.php">Logout</a></header>
  <main class="container">
    <h2>Keranjang</h2>
    <?php if (empty($items)): ?>
      <p>Keranjang kosong. <a href="index.php">Belanja sekarang</a></p>
    <?php else: ?>
      <form method="post">
      <table class="cart-table">
        <thead><tr><th>Produk</th><th>Harga</th><th>Jmlh</th><th>Subtotal</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php $total=0; foreach($items as $it): $sub = $it['price']*$it['quantity']; $total += $sub; ?>
          <tr>
            <td><?=htmlspecialchars($it['name'])?></td>
            <td>Rp <?=number_format($it['price'],0,',','.')?></td>
            <td><input name="qty[<?=intval($it['id_cart'])?>]" type="number" min="1" value="<?=intval($it['quantity'])?>"></td>
            <td>Rp <?=number_format($sub,0,',','.')?></td>
            <td><button name="remove" value="<?=intval($it['id_cart'])?>" type="submit">Hapus</button></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <div class="cart-actions">
        <button type="submit" name="update">Update Cart</button>
        <a class="btn" href="checkout.php?total=<?=urlencode($total)?>">Checkout (Rp <?=number_format($total,0,',','.')?>)</a>
      </div>
      </form>
    <?php endif; ?>
  </main>
</body></html>
