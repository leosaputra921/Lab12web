<?php
session_start();

require_once __DIR__ . "/../class/Database.php";
require_once __DIR__ . "/../class/Auth.php";

header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");
header("X-Content-Type-Options: nosniff");

function artikelApiRespond($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function artikelApiReadInput()
{
    $raw = file_get_contents("php://input");
    $input = json_decode($raw, true);
    if (!is_array($input)) {
        artikelApiRespond(400, ["success" => false, "message" => "Body harus berupa JSON object yang valid."]);
    }
    return $input;
}

function artikelApiId($value)
{
    $id = filter_var($value, FILTER_VALIDATE_INT);
    return $id !== false && $id > 0 ? $id : null;
}

function artikelApiValidateArticle($input)
{
    foreach (["judul", "kategori", "isi"] as $field) {
        if (!isset($input[$field]) || !is_string($input[$field]) || trim($input[$field]) === "") {
            artikelApiRespond(422, ["success" => false, "message" => "Judul, kategori, dan isi wajib diisi sebagai teks."]);
        }
    }

    $status = isset($input["status"]) ? $input["status"] : "Draft";
    $tag = isset($input["tag"]) ? $input["tag"] : "";
    if (!is_string($status) || !in_array($status, ["Draft", "Terbit"], true)) {
        artikelApiRespond(422, ["success" => false, "message" => "Status harus Draft atau Terbit."]);
    }
    if (!is_string($tag)) {
        artikelApiRespond(422, ["success" => false, "message" => "Tag harus berupa teks."]);
    }

    return [
        trim($input["judul"]),
        trim($input["kategori"]),
        $status,
        trim($tag),
        trim($input["isi"])
    ];
}

$method = $_SERVER["REQUEST_METHOD"] ?? "GET";
if (!in_array($method, ["GET", "POST", "PUT", "DELETE"], true)) {
    header("Allow: GET, POST, PUT, DELETE");
    artikelApiRespond(405, ["success" => false, "message" => "Metode HTTP tidak didukung."]);
}
if (in_array($method, ["POST", "PUT", "DELETE"], true) && !Auth::check()) {
    artikelApiRespond(401, ["success" => false, "message" => "Silakan login untuk mengubah artikel."]);
}

try {
    $db = new Database();

    if ($method === "GET") {
        if (array_key_exists("id", $_GET)) {
            $id = artikelApiId($_GET["id"]);
            if ($id === null) {
                artikelApiRespond(400, ["success" => false, "message" => "ID artikel tidak valid."]);
            }
            $article = $db->getArticle($id);
            if (!$article) {
                artikelApiRespond(404, ["success" => false, "message" => "Artikel tidak ditemukan."]);
            }
            artikelApiRespond(200, ["success" => true, "data" => $article]);
        }
        artikelApiRespond(200, ["success" => true, "data" => $db->getAllArticles()]);
    }

    if ($method === "POST") {
        $article = artikelApiValidateArticle(artikelApiReadInput());
        $id = $db->insertArticle($article[0], $article[1], $article[2], $article[3], $article[4]);
        artikelApiRespond(201, ["success" => true, "data" => $db->getArticle($id)]);
    }

    if ($method === "PUT") {
        $input = artikelApiReadInput();
        $id = artikelApiId(isset($input["id"]) ? $input["id"] : ($_GET["id"] ?? null));
        if ($id === null) {
            artikelApiRespond(400, ["success" => false, "message" => "ID artikel wajib diisi dan harus valid."]);
        }
        if (!$db->getArticle($id)) {
            artikelApiRespond(404, ["success" => false, "message" => "Artikel tidak ditemukan."]);
        }
        $article = artikelApiValidateArticle($input);
        $db->updateArticle($id, $article[0], $article[1], $article[2], $article[3], $article[4]);
        artikelApiRespond(200, ["success" => true, "data" => $db->getArticle($id)]);
    }

    if ($method === "DELETE") {
        $id = artikelApiId($_GET["id"] ?? null);
        if ($id === null) {
            $input = artikelApiReadInput();
            $id = artikelApiId($input["id"] ?? null);
        }
        if ($id === null) {
            artikelApiRespond(400, ["success" => false, "message" => "ID artikel wajib diisi dan harus valid."]);
        }
        if (!$db->getArticle($id)) {
            artikelApiRespond(404, ["success" => false, "message" => "Artikel tidak ditemukan."]);
        }
        $db->deleteArticle($id);
        artikelApiRespond(200, ["success" => true, "message" => "Artikel berhasil dihapus."]);
    }

} catch (Throwable $e) {
    error_log($e->getMessage());
    artikelApiRespond(500, ["success" => false, "message" => "Terjadi kesalahan saat memproses permintaan API."]);
}
