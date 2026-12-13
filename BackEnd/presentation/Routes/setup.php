<?php

header("Access-Control-Allow-Origin: http://127.0.0.1:5500");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit;
}

date_default_timezone_set("Europe/Belgrade");

session_name("login_session");

session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "secure" => false,
    "httponly" => true,
    "samesite" => "Lax"
]);

session_start();

$action = $_GET["action"] ?? "";
$id = $_GET["id"] ?? null;

$data = json_decode(file_get_contents("php://input"), true) ?? [];

function requireLogin()
{
    if (!isset($_SESSION["user_id"])) {
        http_response_code(401);
        throw new Exception("Ju lutem kyçuni së pari");
    }

    return $_SESSION["user_id"];
}

function requireAdmin()
{
    requireLogin();

    if (($_SESSION["role"] ?? "") !== "admin") {
        http_response_code(403);
        throw new Exception("Kërkohet qasje si admin");
    }
}

function requireId($id)
{
    if (!$id) {
        throw new Exception("ID është e detyrueshme");
    }

    return $id;
}

function sendSuccess($result)
{
    echo json_encode([
        "success" => true,
        "data" => $result
    ]);
}

function sendError($e)
{
    if (http_response_code() < 400) {
        http_response_code(400);
    }

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
