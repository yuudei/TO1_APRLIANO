<?php
session_start();
require 'db_connect.php';

$id_product = intval($_POST['id_product'] ?? 0);
$quantity = max(1, intval($_POST['quantity'] ?? 1));

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$id_user = $_SESSION['user']['id_user'];

$stmt = $mysqli->prepare("INSERT INTO carts (id_user, id_product, quantity) VALUES (?, ?, ?)
  ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)");
$stmt->bind_param("iii", $id_user, $id_product, $quantity);
$stmt->execute();

header('Location: cart.php');
exit;
?>
