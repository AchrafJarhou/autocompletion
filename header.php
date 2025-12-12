<?php require_once __DIR__ . '/db.php'; ?>
<header>
    <form action="recherche.php" method="GET" id="searchForm">
        <input type="text" id="searchInput" name="search" autocomplete="off" placeholder="Rechercher...">
        <button type="submit">🔍</button>

        <ul id="results"></ul>
    </form>
</header>

<link rel="stylesheet" href="style.css">
<script src="search.js"></script>
