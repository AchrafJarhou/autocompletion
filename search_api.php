<?php
include "db.php";

$search = $_GET["search"] ?? "";

$stmt1 = $pdo->prepare("SELECT * FROM degemons WHERE nom LIKE :start ORDER BY nom LIMIT 10");
$stmt1->execute(['start' => "$search%"]);
$starts = $stmt1->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $pdo->prepare("SELECT * FROM degemons WHERE nom LIKE :contains AND nom NOT LIKE :start ORDER BY nom LIMIT 10");
$stmt2->execute([
    'contains' => "%$search%",
    'start' => "$search%"
]);
$contains = $stmt2->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "starts" => $starts,
    "contains" => $contains
]);
