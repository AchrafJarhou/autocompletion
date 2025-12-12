<?php
require_once __DIR__ . "/header.php";
require_once __DIR__ . "/db.php";

$id = $_GET["id"] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM degemons WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();
?>

<h2><?= $p["nom"] ?></h2>
<p><?= $p["description"] ?></p>
<a href="index.php">⬅ Retour</a>
