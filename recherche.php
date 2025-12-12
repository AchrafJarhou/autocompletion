<?php
require_once __DIR__ . "/header.php";
require_once __DIR__ . "/db.php";

$search = $_GET["search"] ?? "";

$stmt = $pdo->prepare("SELECT * FROM degemons WHERE nom LIKE :search");
$stmt->execute(['search' => "%$search%"]);
$results = $stmt->fetchAll();
?>

<h2>Résultats pour : "<?= htmlspecialchars($search) ?>"</h2>

<ul class="list">
<?php foreach ($results as $p): ?>
    <li><a href="element.php?id=<?= $p["id"] ?>"><?= $p["nom"] ?></a></li>
<?php endforeach; ?>
</ul>
