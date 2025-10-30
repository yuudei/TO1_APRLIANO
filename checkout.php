<?php
session_start();
require 'db_connect.php';
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
$id_user = $_SESSION['user']['id_user'];

$stmt = $mysqli->prepare("SELECT c.id_cart, c.quantity, p.id_product, p.price FROM carts c JOIN products p ON c.id_product=p.id_product WHERE c.id_user=?");
$stmt->bind_param("i",$id_user);
$stmt->execute();
$res = $stmt->get_result();
$items = $res->fetch_all(MYSQLI_ASSOC);
if (empty($items)) {
    header('Location: cart.php'); exit;
}

$total = 0;
foreach($items as $it) $total += $it['quantity'] * $it['price'];

$ins = $mysqli->prepare("INSERT INTO orders (id_user, total_price) VALUES (?, ?)");
$ins->bind_param("id", $id_user, $total);
$ins->execute();
$id_order = $ins->insert_id;

$insItem = $mysqli->prepare("INSERT INTO order_items (id_order, id_product, quantity, price) VALUES (?, ?, ?, ?)");
foreach($items as $it) {
    $idp = intval($it['id_product']);
    $qty = intval($it['quantity']);
    $price = floatval($it['price']);
    $insItem->bind_param("iiid", $id_order, $idp, $qty, $price);
    $insItem->execute();
}

$del = $mysqli->prepare("DELETE FROM carts WHERE id_user=?");
$del->bind_param("i", $id_user);
$del->execute();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Checkout</title>
<link rel="stylesheet" href="assets/style.css"></head><body>
  <main class="container">
    <h2>Terima kasih! Pesanan Anda telah dibuat.</h2>
    <p>ID Order: <strong>#<?=intval($id_order)?></strong></p>
    <p>Total: Rp <?=number_format($total,0,',','.')?></p>
    <p><a href="index.php">Kembali ke beranda</a></p>
  </main>
</body></html>
