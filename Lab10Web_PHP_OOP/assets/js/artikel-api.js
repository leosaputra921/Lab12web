(function () {
    "use strict";

    var articleList = document.getElementById("articleList");
    var message = document.getElementById("articleApiMessage");
    var reloadButton = document.getElementById("reloadArticles");

    if (!articleList || !message || !reloadButton) {
        return;
    }

    function addCell(row, value) {
        var cell = document.createElement("td");
        cell.textContent = value == null ? "" : String(value);
        row.appendChild(cell);
        return cell;
    }

    function renderArticles(articles) {
        articleList.textContent = "";
        if (articles.length === 0) {
            var emptyRow = document.createElement("tr");
            var emptyCell = addCell(emptyRow, "Belum ada data artikel.");
            emptyCell.colSpan = 6;
            articleList.appendChild(emptyRow);
            return;
        }

        articles.forEach(function (article, index) {
            var row = document.createElement("tr");
            addCell(row, index + 1);
            addCell(row, article.judul);
            addCell(row, article.kategori);
            addCell(row, article.status);
            addCell(row, article.tag);

            var actions = document.createElement("td");
            var editLink = document.createElement("a");
            editLink.href = articleList.dataset.baseUrl + "/artikel/ubah?id=" + encodeURIComponent(article.id);
            editLink.textContent = "Ubah";
            actions.appendChild(editLink);
            actions.appendChild(document.createTextNode(" | "));

            var deleteLink = document.createElement("a");
            deleteLink.href = articleList.dataset.baseUrl + "/artikel/hapus?id=" + encodeURIComponent(article.id);
            deleteLink.textContent = "Hapus";
            deleteLink.addEventListener("click", function (event) {
                if (!window.confirm("Yakin ingin menghapus artikel ini?")) {
                    event.preventDefault();
                }
            });
            actions.appendChild(deleteLink);
            row.appendChild(actions);
            articleList.appendChild(row);
        });
    }

    function loadArticles() {
        reloadButton.disabled = true;
        message.textContent = "Memuat daftar artikel dari API...";
        message.className = "alert";

        fetch(articleList.dataset.apiUrl, {
            headers: { "Accept": "application/json" },
            credentials: "same-origin"
        })
            .then(function (response) {
                return response.json().then(function (payload) {
                    if (!response.ok || !payload.success || !Array.isArray(payload.data)) {
                        throw new Error(payload.message || "Respons API tidak valid.");
                    }
                    return payload.data;
                });
            })
            .then(function (articles) {
                renderArticles(articles);
                message.textContent = "Daftar artikel berhasil dimuat melalui API.";
                message.className = "alert success";
            })
            .catch(function (error) {
                message.textContent = "Gagal memuat artikel dari API. Data awal tetap ditampilkan. " + error.message;
                message.className = "alert error";
            })
            .then(function () {
                reloadButton.disabled = false;
            });
    }

    reloadButton.addEventListener("click", loadArticles);
    loadArticles();
}());
