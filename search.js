const input = document.getElementById("searchInput");
const resultsBox = document.getElementById("results");

input.addEventListener("input", () => {
    let query = input.value.trim();
    resultsBox.innerHTML = "";

    if (query.length === 0) return;

    fetch("search_api.php?search=" + query)
        .then(res => res.json())
        .then(data => {
            resultsBox.innerHTML = "";

            // Résultats commençant par…
            if (data.starts.length > 0) {
                data.starts.forEach(p => {
                    resultsBox.innerHTML += `<li><a href="element.php?id=${p.id}">${p.nom}</a></li>`;
                });
                resultsBox.innerHTML += `<li class="separator">-- Contient "${query}" --</li>`;
            }

            // Résultats contenant…
            data.contains.forEach(p => {
                resultsBox.innerHTML += `<li><a href="element.php?id=${p.id}">${p.nom}</a></li>`;
            });
        });
});
