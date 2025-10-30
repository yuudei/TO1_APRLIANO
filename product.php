<?php
session_start();
require 'db_connect.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT * FROM products WHERE id_product=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$p = $res->fetch_assoc();
if (!$p) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html><head><meta charset="utf-8"><title><?=htmlspecialchars($p['name'])?></title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<header class="topbar"><a href="index.php">Home</a></header>
<main class="container">
  <h2><?=htmlspecialchars($p['name'])?></h2>
  <div class="card">
    <div class="img"><?= $p['image_url'] ? "<img src='".htmlspecialchars($p['image_url'])."' alt=''>" : "<div class='placeholder'>No Image</div>" ?></div>
    <p class="price">Rp <?=number_format($p['price'],0,',','.')?></p>
    <p><?=nl2br(htmlspecialchars($p['description']))?></p>
    <form action="add_to_cart.php" method="post">
      <input type="hidden" name="id_product" value="<?=intval($p['id_product'])?>">
      <label>Qty: <input type="number" name="quantity" value="1" min="1"></label>
      <button type="submit">Add to Cart</button>
    </form>
  </div>
</main>
</body>
</html>
