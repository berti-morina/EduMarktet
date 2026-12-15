
<?php

require_once __DIR__ . "/../../application/Services/UserService.php";

class AuthController
{
    private $userService;

    public function __construct()
    {
        $this->userService = new UserService();
    }

    public function login($data)
    {
        $user = $this->userService->loginUser(
            $data["email"] ?? "",
            $data["password"] ?? ""
        );

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user->getId();
        $_SESSION["role"] = $user->getRole();

        session_write_close();

        return [
            "user_id" => $user->getId(),
            "name" => $user->getName(),
            "surname" => $user->getSurname(),
            "email" => $user->getEmail(),
            "telephone_number" => $user->getTelephoneNumber(),
            "role" => $user->getRole()
        ];
    }

    public function getCurrentUser()
    {
        if (!isset($_SESSION["user_id"])) {
            throw new Exception("No user session found");
        }

        $user = $this->userService->getUserById($_SESSION["user_id"]);

        return [
            "user_id" => $user->getId(),
            "name" => $user->getName(),
            "surname" => $user->getSurname(),
            "email" => $user->getEmail(),
            "telephone_number" => $user->getTelephoneNumber(),
            "role" => $user->getRole()
        ];
    }

    public function logout()
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();

            setcookie(session_name(), "", [
                "expires" => time() - 42000,
                "path" => $params["path"],
                "domain" => $params["domain"],
                "secure" => $params["secure"],
                "httponly" => $params["httponly"],
                "samesite" => $params["samesite"]
            ]);
        }

        session_destroy();

        return "Logged out successfully";
    }
}
