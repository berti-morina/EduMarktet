
<?php

header("Access-Control-Allow-Origin: http://127.0.0.1:5500");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit;
}

session_name("login_session");

session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "secure" => false,
    "httponly" => true,
    "samesite" => "Lax"
]);

session_start();

require_once __DIR__ . "/../Controllers/UserController.php";
require_once __DIR__ . "/../Controllers/AuthController.php";

$userController = new UserController();
$authController = new AuthController();

$action = $_GET["action"] ?? "";
$id = $_GET["id"] ?? null;

$data = json_decode(file_get_contents("php://input"), true) ?? [];

try {

    
    if ($action === "register") {
        $result = $userController->create($data);
    }

    
    elseif ($action === "login") {
        $result = $authController->login($data);
    }

    
    elseif ($action === "me") {
        $result = $authController->getCurrentUser();
    }

    
    elseif ($action === "logout") {
        $result = $authController->logout();
    }

    
    elseif ($action === "updateMe") {
        if (!isset($_SESSION["user_id"])) {
            http_response_code(401);
            throw new Exception("Please login first");
        }

        $result = $userController->update($_SESSION["user_id"], $data);
    }

    else {

        
        if (!isset($_SESSION["user_id"])) {
            http_response_code(401);
            throw new Exception("Please login first");
        }

        
        if (($_SESSION["role"] ?? "") !== "admin") {
            http_response_code(403);
            throw new Exception("Admin access required");
        }

        
        if ($action === "users") {
            $result = $userController->getAll();
        }

        
        elseif ($action === "user") {
            if (!$id) {
                throw new Exception("User ID is required");
            }

            $result = $userController->getById($id);
        }

        
        elseif ($action === "addUser") {
            $result = $userController->create($data);
        }

        
        elseif ($action === "updateUser") {
            if (!$id) {
                throw new Exception("User ID is required");
            }

            $result = $userController->update($id, $data);
        }

       
        elseif ($action === "deleteUser") {
            if (!$id) {
                throw new Exception("User ID is required");
            }

            if ($id == $_SESSION["user_id"]) {
                throw new Exception("You cannot delete your own account");
            }

            $result = $userController->delete($id);
        }

        else {
            throw new Exception("Invalid action");
        }
    }

    echo json_encode([
        "success" => true,
        "data" => $result
    ]);

} catch (Throwable $e) {

    if (http_response_code() < 400) {
        http_response_code(400);
    }

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
