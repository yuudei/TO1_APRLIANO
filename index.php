<?php
session_start();
require 'db_connect.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>E-Commerce</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="topbar">
    <h1><a href="index.php">Ian Shop</a></h1>
    <nav>
      <?php if(isset($_SESSION['user'])): ?>
         <?=htmlspecialchars($_SESSION['user']['username'])?> |
        <a href="cart.php">Cart</a> |
        <a href="logout.php">Logout</a>
        <?php if($_SESSION['user']['is_admin']): ?>
          | <a href="admin_dashboard.php">Admin</a>
        <?php endif; ?>
      <?php else: ?>
        <a href="login.php">Login</a> | <a href="register.php">Register</a> | <a href="cart.php">Cart</a>
      <?php endif; ?>
    </nav>
  </header>

  <main class="container">
    <h2>Produk</h2>
    <div class="products-grid">
      <?php
      $res = $mysqli->query("SELECT * FROM products ORDER BY created_at DESC");
      while($p = $res->fetch_assoc()):
      ?>
      <div class="card">
        <div class="img"><?= $p['image_url'] ? "<img src='".htmlspecialchars($p['image_url'])."' alt=''>" : "<div class='placeholder'>No Image</div>" ?></div>
        <h3><?=htmlspecialchars($p['name'])?></h3>
        <p class="price">Rp <?=number_format($p['price'],0,',','.')?></p>
        <p class="desc"><?=nl2br(htmlspecialchars($p['description']))?></p>
        <form action="add_to_cart.php" method="post">
          <input type="hidden" name="id_product" value="<?=intval($p['id_product'])?>">
          <label>Jmlh: <input type="number" name="quantity" value="1" min="1" /></label>
          <button type="submit">Add to Cart</button>
        </form>
        <p><a href="product.php?id=<?=intval($p['id_product'])?>">Detail</a></p>
      </div>
      <?php endwhile; ?>
    </div>
  </main>
  <script src="assets/script.js"></script>
</body>
</html>
